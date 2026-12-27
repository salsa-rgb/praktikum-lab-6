<div class="mb-3">
    <label class="form-label">Supplier Name</label>
    <input type="text"
           name="supplier_name"
           class="form-control"
           value="{{ old('supplier_name', $supplier->supplier_name ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text"
           name="phone"
           class="form-control"
           value="{{ old('phone', $supplier->phone ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email"
           name="email"
           class="form-control"
           value="{{ old('email', $supplier->email ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Address</label>

    <textarea
        name="address"
        class="form-control"
        rows="4">{{ old('address', $supplier->address ?? '') }}</textarea>
</div>