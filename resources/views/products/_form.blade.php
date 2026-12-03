@php $p = $product ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Ürün adı</label>
    <input name="name" value="{{ old('name', $p?->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">SKU</label>
        <input name="sku" value="{{ old('sku', $p?->sku) }}"
               class="form-control @error('sku') is-invalid @enderror">
        @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Fiyat (₺)</label>
        <input name="price" value="{{ old('price', $p?->price) }}"
               class="form-control @error('price') is-invalid @enderror">
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Stok</label>
        <input name="stock" value="{{ old('stock', $p?->stock ?? 0) }}"
               class="form-control @error('stock') is-invalid @enderror">
        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Açıklama</label>
    <textarea name="description" rows="4" class="form-control">{{ old('description', $p?->description) }}</textarea>
</div>

<div class="form-check mb-3">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
           @checked(old('is_active', $p?->is_active ?? true))>
    <label class="form-check-label" for="is_active">Aktif</label>
</div>
