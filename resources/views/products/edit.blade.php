@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Ürünü düzenle</h1>
<form method="post" action="{{ route('products.update', $product) }}">
    @csrf
    @method('PUT')
    @include('products._form')
    <button class="btn btn-primary">Güncelle</button>
    <a href="{{ route('products.index') }}" class="btn btn-link">İptal</a>
</form>
@endsection
