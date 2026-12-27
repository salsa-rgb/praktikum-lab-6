<div class="mb-3">
    <label class="form-label">Product</label>
    <select name="product_id" class="form-control" required>
        <option value="">-- Pilih Product --</option>

        @foreach($products as $product)
            <option value="{{ $product->id }}"
                {{ old('product_id', $stockOut->product_id ?? '') == $product->id ? 'selected' : '' }}>
                {{ $product->product_name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Quantity</label>
    <input type="number"
           name="quantity"
           class="form-control"
           value="{{ old('quantity', $stockOut->quantity ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Destination</label>
    <input type="text"
           name="destination"
           class="form-control"
           value="{{ old('destination', $stockOut->destination ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Issued Date</label>
    <input type="date"
           name="issued_date"
           class="form-control"
           value="{{ old('issued_date', $stockOut->issued_date ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea
        name="notes"
        class="form-control">{{ old('notes', $stockOut->notes ?? '') }}</textarea>
</div>