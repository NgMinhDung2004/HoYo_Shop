<div class="form-row">
    <div class="form-group col-md-4">
        <label>Mã</label>
        <input type="text" name="code" class="form-control" value="{{ old('code', $coupon->code ?? '') }}" required>
        @error('code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-8">
        <label>Tên (tuỳ chọn)</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $coupon->name ?? '') }}">
        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label>Loại</label>
        <select name="type" class="form-control" required>
            @php($type = old('type', $coupon->type ?? 'fixed'))
            <option value="fixed" {{ $type === 'fixed' ? 'selected' : '' }}>Giảm tiền</option>
            <option value="percent" {{ $type === 'percent' ? 'selected' : '' }}>Giảm %</option>
        </select>
        @error('type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-3">
        <label>Giá trị</label>
        <input type="number" name="value" step="0.01" min="0" class="form-control" value="{{ old('value', $coupon->value ?? 0) }}" required>
        @error('value')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-3">
        <label>Đơn tối thiểu</label>
        <input type="number" name="min_subtotal" step="0.01" min="0" class="form-control" value="{{ old('min_subtotal', $coupon->min_subtotal ?? '') }}">
        @error('min_subtotal')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-3">
        <label>Max giảm (chỉ %)</label>
        <input type="number" name="max_discount" step="0.01" min="0" class="form-control" value="{{ old('max_discount', $coupon->max_discount ?? '') }}">
        @error('max_discount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label>Giới hạn lượt dùng</label>
        <input type="number" name="usage_limit" min="1" class="form-control" value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}">
        @error('usage_limit')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-3">
        <label>Bắt đầu (tuỳ chọn)</label>
        <input type="datetime-local" name="starts_at" class="form-control" value="{{ old('starts_at', isset($coupon) && $coupon->starts_at ? $coupon->starts_at->format('Y-m-d\\TH:i') : '') }}">
        @error('starts_at')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-3">
        <label>Kết thúc (tuỳ chọn)</label>
        <input type="datetime-local" name="ends_at" class="form-control" value="{{ old('ends_at', isset($coupon) && $coupon->ends_at ? $coupon->ends_at->format('Y-m-d\\TH:i') : '') }}">
        @error('ends_at')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-3 d-flex align-items-end">
        <div class="form-check">
                <!-- Checkbox phải gửi 0/1 để rule validate boolean không lỗi -->
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox"
                    name="is_active"
                    value="1"
                    class="form-check-input"
                    id="is_active"
                    {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Đang bật</label>
        </div>
    </div>
</div>

