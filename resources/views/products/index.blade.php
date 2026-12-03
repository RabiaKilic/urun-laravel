@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Ürünler</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Yeni ürün</a>
</div>

<form method="get" class="input-group mb-3">
    <input name="q" value="{{ $q }}" class="form-control" placeholder="Ad veya SKU ara">
    <button class="btn btn-outline-secondary">Ara</button>
</form>

<table class="table table-striped bg-white align-middle">
    <thead>
        <tr><th>#</th><th>Ad</th><th>SKU</th><th>Fiyat</th><th>Stok</th><th>Durum</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->sku }}</td>
            <td>{{ number_format($p->price, 2, ',', '.') }} ₺</td>
            <td class="{{ $p->stock < 5 ? 'text-danger fw-bold' : '' }}">{{ $p->stock }}</td>
            <td>{{ $p->is_active ? 'Aktif' : 'Pasif' }}</td>
            <td class="text-end">
                <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                <form action="{{ route('products.destroy', $p) }}" method="post" class="d-inline"
                      onsubmit="return confirm('Silinsin mi?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Sil</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Ürün bulunamadı.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $products->links() }}
@endsection
