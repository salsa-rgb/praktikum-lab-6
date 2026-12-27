<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Product Code</label>
        <input type="text" name="product_code" class="form-control"
            value="{{ old('product_code', $product->product_code ?? '') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="product_name" class="form-control"
            value="{{ old('product_name', $product->product_name ?? '') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Select Category --</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->category_name }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select" required>

            <option value="">-- Select Supplier --</option>

            @foreach($suppliers as $supplier)

                <option value="{{ $supplier->id }}"
                    {{ old('supplier_id', $product->supplier_id ?? '') == $supplier->id ? 'selected' : '' }}>

                    {{ $supplier->supplier_name }}

                </option>

            @endforeach

        </select>
    </div>

    <div class="col-md-4 mb-3">
        <label>Unit</label>

        <input type="text"
            name="unit"
            class="form-control"
            value="{{ old('unit', $product->unit ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">

        <label>Minimum Stock</label>

        <input type="number"
            name="minimum_stock"
            class="form-control"
            value="{{ old('minimum_stock', $product->minimum_stock ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">

        <label>Safety Stock</label>

        <input type="number"
            name="safety_stock"
            class="form-control"
            value="{{ old('safety_stock', $product->safety_stock ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">

        <label>Lead Time (days)</label>

        <input type="number"
            name="lead_time"
            class="form-control"
            value="{{ old('lead_time', $product->lead_time ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">

        <label>Average Daily Sales</label>

        <input type="number"
            step="0.01"
            name="avg_daily_sales"
            class="form-control"
            value="{{ old('avg_daily_sales', $product->avg_daily_sales ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">

        <label>Purchase Price</label>

        <input type="number"
            step="0.01"
            name="purchase_price"
            class="form-control"
            value="{{ old('purchase_price', $product->purchase_price ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">

        <label>Selling Price</label>

        <input type="number"
            step="0.01"
            name="selling_price"
            class="form-control"
            value="{{ old('selling_price', $product->selling_price ?? '') }}">
    </div>

</div>