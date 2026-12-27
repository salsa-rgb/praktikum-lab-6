<div class="mb-3">

<label>Product</label>

<select name="product_id" class="form-control">

@foreach($products as $product)

<option
value="{{ $product->id }}"
{{ old('product_id',$stockIn->product_id ?? '')==$product->id?'selected':'' }}>

{{ $product->product_name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Supplier</label>

<select name="supplier_id" class="form-control">

@foreach($suppliers as $supplier)

<option
value="{{ $supplier->id }}"
{{ old('supplier_id',$stockIn->supplier_id ?? '')==$supplier->id?'selected':'' }}>

{{ $supplier->supplier_name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">
    <label>Tanggal Masuk</label>

    <input
        type="date"
        name="received_date"
        class="form-control"
        value="{{ old('received_date', $stockIn->received_date ?? '') }}">
</div>

<div class="mb-3">
    <label>Harga Beli</label>

    <input
        type="number"
        step="0.01"
        name="purchase_price"
        class="form-control"
        value="{{ old('purchase_price', $stockIn->purchase_price ?? '') }}">
</div>

<div class="mb-3">

<label>Quantity</label>

<input type="number"
name="quantity"
class="form-control"
value="{{ old('quantity',$stockIn->quantity ?? '') }}">

</div>

<div class="mb-3">
    <label>Catatan</label>

    <textarea
        name="notes"
        class="form-control">{{ old('notes', $stockIn->notes ?? '') }}</textarea>
</div>

<button class="btn btn-success">

Simpan

</button>

<a href="{{ route('stock-ins.index') }}"
class="btn btn-secondary">

Kembali

</a>