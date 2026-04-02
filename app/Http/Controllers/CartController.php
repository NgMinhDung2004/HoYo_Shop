<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $cart = Auth::user()->cart()->with('items.product')->first();
        $checkoutSummary = session()->get('checkout_summary');

        return view('cart.index', compact('cart', 'checkoutSummary'));
    }

    public function add(Request $request, Product $product)
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        // Tạo giỏ hàng nếu chưa có
        $cart = $user->cart ?? Cart::create(['user_id' => $user->id]);

        // Kiểm tra sản phẩm đã có trong giỏ chưa
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            // Cập nhật số lượng
            $cartItem->update([
                'quantity' => $cartItem->quantity + $request->quantity,
            ]);
        } else {
            // Thêm sản phẩm mới
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        }

        return redirect()->back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Đảm bảo item thuộc về user hiện tại
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Đã cập nhật số lượng.');
    }

    public function remove(CartItem $cartItem)
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        // Đảm bảo item thuộc về user hiện tại
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    public function checkout(Request $request)
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $user = Auth::user();
        $cart = $user->cart()->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Giỏ hàng trống, không thể thanh toán.');
        }

        $request->validate([
            'discount_code' => 'nullable|string|max:40',
            'shipping_code' => 'nullable|string|max:30',
            'payment_method' => 'required|in:cod,momo',

            // Vị trí/địa chỉ nhận hàng
            'province' => 'required|string|max:120',
            'district' => 'required|string|max:120',
            'ward' => 'required|string|max:120',
            'street_address' => 'required|string|max:255',
        ], [
            'province.required' => 'Vui lòng nhập Tỉnh/Thành phố.',
            'district.required' => 'Vui lòng nhập Quận/Huyện.',
            'ward.required' => 'Vui lòng nhập Phường/Xã.',
            'street_address.required' => 'Vui lòng nhập địa chỉ cụ thể.',
        ]);

        $paymentMethod = (string) $request->input('payment_method');

        $subtotal = (float) $cart->total;

        $discountCode = strtoupper(trim((string) $request->input('discount_code', '')));
        $shippingCode = strtoupper(trim((string) $request->input('shipping_code', '')));

        [$discountAmount, $discountLabel, $appliedCoupon] = $this->calculateDiscount($subtotal, $discountCode);
        [$shippingFee, $shippingLabel] = $this->calculateShippingFee($shippingCode);

        // Nếu user có nhập mã nhưng không áp dụng được => báo lỗi rõ ràng
        if ($discountCode !== '' && !$appliedCoupon) {
            return redirect()->back()->withInput()->with('error', $discountLabel);
        }

        $grandTotal = max(0, $subtotal - $discountAmount + $shippingFee);

        $fullAddress = trim(sprintf(
            '%s, %s, %s, %s',
            $request->input('street_address'),
            $request->input('ward'),
            $request->input('district'),
            $request->input('province'),
        ));

        // Tạo đơn hàng + chi tiết đơn
        $discountCodeToStore = $appliedCoupon ? $discountCode : null;
        $order = Order::create([
            'user_id' => $user->id,
            'subtotal' => $subtotal,

            'discount_code' => $discountCodeToStore,
            'discount_amount' => $discountAmount,

            'shipping_code' => $shippingCode ?: null,
            'shipping_fee' => $shippingFee,

            'total' => $grandTotal,

            'province' => $request->input('province'),
            'district' => $request->input('district'),
            'ward' => $request->input('ward'),
            'street_address' => $request->input('street_address'),
            'full_address' => $fullAddress,

            'status' => $paymentMethod === 'momo' ? 'awaiting_payment' : 'pending',
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentMethod === 'momo' ? 'unpaid' : 'unpaid',
        ]);

        foreach ($cart->items as $item) {
            $OrderItem = new OrderItem([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product?->name ?? '—',
                'product_image' => $item->product?->image ? basename($item->product->image) : null,
                'price' => (float) $item->price,
                'quantity' => (int) $item->quantity,
                'line_total' => (float) ($item->price * $item->quantity),
            ]);
            $order->items()->save($OrderItem);
        }

        // Xóa cart sau khi tạo order
        $cart->items()->delete();
        session()->forget('checkout_summary');

        // Cập nhật số lượt đã dùng cho coupon hợp lệ
        if ($appliedCoupon) {
            $couponQuery = Coupon::query()->where('id', $appliedCoupon->id);

            // Nếu có giới hạn lượt dùng thì chỉ tăng khi chưa đạt
            if ($appliedCoupon->usage_limit !== null) {
                $couponQuery->where('used_count', '<', $appliedCoupon->usage_limit)->increment('used_count');
            } else {
                $couponQuery->increment('used_count');
            }
        }

        if ($paymentMethod === 'momo') {
            return $this->redirectToMomo($order);
        }

        return redirect()->route('user.orders.index')
            ->with('success', 'Đã tạo đơn hàng thành công. Mã đơn: #' . $order->id . ' (COD)');
    }

    public function payAgainMomo(Order $order)
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        abort_unless($order->user_id === Auth::id(), 403);

        if (($order->payment_method ?? '') !== 'momo') {
            return redirect()->route('user.orders.show', $order->id)->with('error', 'Đơn này không dùng MoMo.');
        }

        if (($order->payment_status ?? '') === 'paid') {
            return redirect()->route('user.orders.show', $order->id)->with('success', 'Đơn này đã thanh toán.');
        }

        // Cho phép tạo giao dịch MoMo mới cho cùng đơn
        $order->update([
            'status' => 'awaiting_payment',
            'payment_status' => 'unpaid',
            'momo_result_code' => null,
            'momo_message' => null,
            'momo_trans_id' => null,
        ]);

        return $this->redirectToMomo($order);
    }

    public function momoCallback(Request $request)
    {
        $resultCode = (string) $request->input('resultCode', '');
        $momoOrderId = (string) $request->input('orderId', '');
        $message = (string) $request->input('message', '');
        $transId = (string) $request->input('transId', '');

        $order = $this->findOrderFromMomoOrderId($momoOrderId);
        if (!$order) {
            return redirect()->route('user.orders.index')->with('error', 'Không tìm thấy đơn hàng cho callback MoMo.');
        }

        abort_unless($order->user_id === Auth::id(), 403);

        if ($resultCode === '0') {
            $order->update([
                'status' => 'pending',
                'payment_status' => 'paid',
                'momo_trans_id' => $transId ?: $order->momo_trans_id,
                'momo_result_code' => $resultCode,
                'momo_message' => $message ?: $order->momo_message,
                'paid_at' => now(),
            ]);

            return redirect()->route('user.orders.show', $order->id)
                ->with('success', 'Thanh toán MoMo thành công cho đơn #' . $order->id);
        }

        $order->update([
            'status' => 'payment_failed',
            'payment_status' => 'failed',
            'momo_trans_id' => $transId ?: $order->momo_trans_id,
            'momo_result_code' => $resultCode,
            'momo_message' => $message ?: $order->momo_message,
        ]);

        return redirect()->route('user.orders.show', $order->id)
            ->with('error', 'Thanh toán MoMo không thành công. Bạn có thể thử thanh toán lại.');
    }

    public function momoIpn(Request $request)
    {
        Log::info('MoMo IPN', $request->all());

        $resultCode = (string) $request->input('resultCode', '');
        $momoOrderId = (string) $request->input('orderId', '');
        $message = (string) $request->input('message', '');
        $transId = (string) $request->input('transId', '');

        $order = $this->findOrderFromMomoOrderId($momoOrderId);
        if (!$order) {
            return response()->json(['resultCode' => 0, 'message' => 'Order not found']);
        }

        if ($resultCode === '0') {
            $order->update([
                'status' => 'pending',
                'payment_status' => 'paid',
                'momo_trans_id' => $transId ?: $order->momo_trans_id,
                'momo_result_code' => $resultCode,
                'momo_message' => $message ?: $order->momo_message,
                'paid_at' => $order->paid_at ?? now(),
            ]);
        } else {
            $order->update([
                'status' => 'payment_failed',
                'payment_status' => 'failed',
                'momo_trans_id' => $transId ?: $order->momo_trans_id,
                'momo_result_code' => $resultCode,
                'momo_message' => $message ?: $order->momo_message,
            ]);
        }

        return response()->json(['resultCode' => 0, 'message' => 'Received']);
    }

    protected function redirectToMomo(Order $order)
    {
        $endpoint = (string) config('momo.endpoint');
        $partnerCode = (string) config('momo.partner_code');
        $accessKey = (string) config('momo.access_key');
        $secretKey = (string) config('momo.secret_key');
        $requestType = (string) config('momo.request_type', 'payWithATM');
        $lang = (string) config('momo.lang', 'vi');

        $redirectUrl = route('user.payment.momo.callback');
        $ipnUrl = route('user.payment.momo.ipn');

        $momoOrderId = time() . '_' . $order->id;
        $requestId = uniqid('', true);
        $orderInfo = "Thanh toán đơn hàng #{$order->id}";
        $amount = (string) max(1000, (int) round((float) $order->total));
        $extraData = '';

        $rawHash = "accessKey={$accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$ipnUrl}"
            . "&orderId={$momoOrderId}&orderInfo={$orderInfo}&partnerCode={$partnerCode}"
            . "&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";
        $signature = hash_hmac('sha256', $rawHash, $secretKey);

        $payload = [
            'partnerCode' => $partnerCode,
            'partnerName' => 'HoYo Shop',
            'storeId' => 'HoYoShop',
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $momoOrderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => $lang,
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature,
        ];

        Log::info('MoMo create payment payload', ['order_id' => $order->id, 'payload' => $payload]);

        try {
            $response = Http::withHeaders(['Content-Type' => 'application/json; charset=UTF-8'])
                ->withoutVerifying()
                ->post($endpoint, $payload);

            if (!$response->successful()) {
                Log::error('MoMo create payment failed', [
                    'order_id' => $order->id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return redirect()->route('user.orders.show', $order->id)
                    ->with('error', 'Không thể kết nối MoMo (' . $response->status() . '). Vui lòng thử lại.');
            }

            $json = $response->json();
            Log::info('MoMo create payment response', ['order_id' => $order->id, 'response' => $json]);

            $payUrl = $json['payUrl'] ?? null;
            if (!$payUrl) {
                $msg = $json['message'] ?? 'MoMo không trả về payUrl.';
                return redirect()->route('user.orders.show', $order->id)
                    ->with('error', 'Không tạo được link thanh toán MoMo: ' . $msg);
            }

            $order->update([
                'momo_request_id' => $requestId,
                'momo_order_id' => $momoOrderId,
                'momo_result_code' => null,
                'momo_message' => null,
                'momo_trans_id' => null,
            ]);

            return redirect()->away($payUrl);
        } catch (\Throwable $e) {
            Log::error('MoMo request exception', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            return redirect()->route('user.orders.show', $order->id)
                ->with('error', 'Lỗi khi tạo thanh toán MoMo: ' . $e->getMessage());
        }
    }

    protected function findOrderFromMomoOrderId(string $momoOrderId): ?Order
    {
        if ($momoOrderId === '') {
            return null;
        }

        // Nếu MoMo trả về orderId dạng "time_orderId"
        if (str_contains($momoOrderId, '_')) {
            $parts = explode('_', $momoOrderId);
            $id = (int) end($parts);
            return $id > 0 ? Order::find($id) : null;
        }

        // Fallback: tìm theo cột momo_order_id (nếu MoMo trả về đúng chuỗi đã lưu)
        return Order::where('momo_order_id', $momoOrderId)->first();
    }

    /**
     * Trả về [số tiền giảm, nhãn hiển thị, coupon đã áp dụng (hoặc null)]
     */
    private function calculateDiscount(float $subtotal, string $discountCode): array
    {
        if ($discountCode === '') {
            return [0.0, 'Không áp dụng', null];
        }

        /** @var Coupon|null $coupon */
        $coupon = Coupon::query()->where('code', $discountCode)->first();
        if (!$coupon) {
            return [0.0, 'Mã không hợp lệ', null];
        }

        if (!$coupon->is_active) {
            return [0.0, 'Mã đã tắt', null];
        }

        $now = now();
        if ($coupon->starts_at && $now->lt($coupon->starts_at)) {
            return [0.0, 'Mã chưa hiệu lực', null];
        }
        if ($coupon->ends_at && $now->gt($coupon->ends_at)) {
            return [0.0, 'Mã đã hết hạn', null];
        }

        if ($coupon->min_subtotal !== null && $subtotal < (float) $coupon->min_subtotal) {
            return [0.0, 'Chưa đạt đơn tối thiểu', null];
        }

        if ($coupon->usage_limit !== null && (int) $coupon->used_count >= (int) $coupon->usage_limit) {
            return [0.0, 'Mã đã đạt giới hạn lượt dùng', null];
        }

        $amount = 0.0;
        if ($coupon->type === 'percent') {
            $amount = round($subtotal * ((float) $coupon->value / 100), 2);
            if ($coupon->max_discount !== null) {
                $amount = min($amount, (float) $coupon->max_discount);
            }
        } else {
            // fixed
            $amount = (float) $coupon->value;
        }

        $amount = min(max(0.0, $amount), $subtotal);

        $label = $coupon->name ?: (
            $coupon->type === 'percent'
                ? sprintf('Giảm %s%% (%s)', rtrim(rtrim((string) $coupon->value, '0'), '.'), $coupon->code)
                : sprintf('Giảm %sđ (%s)', number_format((float) $coupon->value, 0, ',', '.'), $coupon->code)
        );

        return [$amount, $label, $coupon];
    }

    /**
     * Trả về [phí vận chuyển, nhãn hiển thị]
     */
    private function calculateShippingFee(string $shippingCode): array
    {
        // Default
        if ($shippingCode === '') {
            return [30000, 'Vận chuyển tiêu chuẩn'];
        }

        if (in_array($shippingCode, ['SHIPFREE', 'FREE', 'MIENPHI'], true)) {
            return [0.0, 'Miễn phí vận chuyển'];
        }

        if (in_array($shippingCode, ['FAST', 'SHIP_FAST'], true)) {
            return [45000, 'Vận chuyển nhanh'];
        }

        if (in_array($shippingCode, ['STANDARD', 'SHIP_STD'], true)) {
            return [30000, 'Vận chuyển tiêu chuẩn'];
        }

        // Mã không hợp lệ => fallback tiêu chuẩn
        return [30000, 'Vận chuyển tiêu chuẩn'];
    }
}
