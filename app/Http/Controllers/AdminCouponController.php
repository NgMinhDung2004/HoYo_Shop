<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class AdminCouponController extends Controller
{
    private function normalizeCode(Request $request): void
    {
        if (!$request->exists('code')) {
            return;
        }

        $code = strtoupper(trim((string) $request->input('code')));
        $request->merge(['code' => $code]);
    }

    private function normalizeOptionalFields(Request $request): void
    {
        // HTML input (đặc biệt type datetime-local/number) có thể submit "" (chuỗi rỗng)
        // => validator 'nullable' sẽ không skip nếu còn "".
        $nullableKeys = ['min_subtotal', 'max_discount', 'usage_limit', 'starts_at', 'ends_at'];

        $merge = [];
        foreach ($nullableKeys as $key) {
            if ($request->exists($key) && $request->input($key) === '') {
                $merge[$key] = null;
            }
        }

        if (!empty($merge)) {
            $request->merge($merge);
        }
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $coupons = Coupon::query()
            ->when($q !== '', fn ($qb) => $qb->where('code', 'like', '%'.$q.'%')->orWhere('name', 'like', '%'.$q.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.coupons.index', compact('coupons', 'q'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $this->normalizeCode($request);
        $this->normalizeOptionalFields($request);

        try {
            $data = $request->validate([
                'code' => 'required|string|max:40|unique:coupons,code',
                'name' => 'nullable|string|max:255',
                'type' => 'required|in:percent,fixed',
                'value' => 'required|numeric|min:0',
                'min_subtotal' => 'nullable|numeric|min:0',
                'max_discount' => 'nullable|numeric|min:0',
                'usage_limit' => 'nullable|integer|min:1',
                'starts_at' => 'nullable|date',
                'ends_at' => [
                    'nullable',
                    'date',
                    Rule::when($request->filled('starts_at'), 'after:starts_at'),
                ],
                'is_active' => 'nullable|boolean',
            ], [
                'code.required' => 'Vui lòng nhập mã.',
                'code.unique' => 'Mã đã tồn tại.',
                'ends_at.after' => 'Ngày kết thúc phải sau ngày bắt đầu.',
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->withInput()->with('error', $e->validator->errors()->first('code') ?: 'Dữ liệu không hợp lệ.');
        }

        $coupon = Coupon::create([
            'code' => strtoupper(trim($data['code'])),
            'name' => $data['name'] ?? null,
            'type' => $data['type'],
            'value' => $data['value'],
            'min_subtotal' => $data['min_subtotal'] ?? null,
            'max_discount' => $data['max_discount'] ?? null,
            'usage_limit' => $data['usage_limit'] ?? null,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'used_count' => 0,
        ]);

        return redirect()->route('admin.coupons.edit', $coupon->id)->with('success', 'Đã tạo mã giảm giá.');
    }

    public function show(Coupon $coupon)
    {
        return redirect()->route('admin.coupons.edit', $coupon->id);
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $this->normalizeCode($request);
        $this->normalizeOptionalFields($request);

        try {
            $data = $request->validate([
                'code' => 'required|string|max:40|unique:coupons,code,' . $coupon->id,
                'name' => 'nullable|string|max:255',
                'type' => 'required|in:percent,fixed',
                'value' => 'required|numeric|min:0',
                'min_subtotal' => 'nullable|numeric|min:0',
                'max_discount' => 'nullable|numeric|min:0',
                'usage_limit' => 'nullable|integer|min:1',
                'starts_at' => 'nullable|date',
                'ends_at' => [
                    'nullable',
                    'date',
                    Rule::when($request->filled('starts_at'), 'after:starts_at'),
                ],
                'is_active' => 'nullable|boolean',
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->withInput()->with('error', $e->validator->errors()->first() ?: 'Dữ liệu không hợp lệ.');
        }

        $coupon->update([
            'code' => strtoupper(trim($data['code'])),
            'name' => $data['name'] ?? null,
            'type' => $data['type'],
            'value' => $data['value'],
            'min_subtotal' => $data['min_subtotal'] ?? null,
            'max_discount' => $data['max_discount'] ?? null,
            'usage_limit' => $data['usage_limit'] ?? null,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        try {
            $coupon->refresh();
        } catch (\Throwable $e) {
            Log::warning('Coupon refresh failed', ['coupon_id' => $coupon->id, 'error' => $e->getMessage()]);
        }

        return redirect()->route('admin.coupons.index')->with('success', 'Đã cập nhật mã giảm giá thành công.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'Đã xóa mã giảm giá.');
    }
}

