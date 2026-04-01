<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'discount_code' => 'nullable|string|max:30',
            'shipping_code' => 'nullable|string|max:30',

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

        $subtotal = (float) $cart->total;

        $discountCode = strtoupper(trim((string) $request->input('discount_code', '')));
        $shippingCode = strtoupper(trim((string) $request->input('shipping_code', '')));

        [$discountAmount, $discountLabel] = $this->calculateDiscount($subtotal, $discountCode);
        [$shippingFee, $shippingLabel] = $this->calculateShippingFee($shippingCode);

        $grandTotal = max(0, $subtotal - $discountAmount + $shippingFee);

        $fullAddress = trim(sprintf(
            '%s, %s, %s, %s',
            $request->input('street_address'),
            $request->input('ward'),
            $request->input('district'),
            $request->input('province'),
        ));

        // Tạo đơn hàng + chi tiết đơn
        $order = Order::create([
            'user_id' => $user->id,
            'subtotal' => $subtotal,

            'discount_code' => $discountCode ?: null,
            'discount_amount' => $discountAmount,

            'shipping_code' => $shippingCode ?: null,
            'shipping_fee' => $shippingFee,

            'total' => $grandTotal,

            'province' => $request->input('province'),
            'district' => $request->input('district'),
            'ward' => $request->input('ward'),
            'street_address' => $request->input('street_address'),
            'full_address' => $fullAddress,

            'status' => 'pending',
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

        return redirect()->route('user.orders.index')
            ->with('success', 'Đã tạo đơn hàng thành công. Mã đơn: #' . $order->id);
    }

    /**
     * Trả về [số tiền giảm, nhãn hiển thị]
     */
    private function calculateDiscount(float $subtotal, string $discountCode): array
    {
        if ($discountCode === 'SALE10') {
            $amount = round($subtotal * 0.10, 2);
            return [min($amount, $subtotal), 'Giảm 10% (SALE10)'];
        }

        if ($discountCode === 'GIAM50K') {
            $amount = 50000;
            return [min($amount, $subtotal), 'Giảm 50.000đ (GIAM50K)'];
        }

        return [0.0, 'Không áp dụng'];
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
