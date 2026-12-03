@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Yeni ürün</h1>
<form method="post" action="{{ route('products.store') }}">
    @csrf
    @include('products._form')
    <button class="btn btn-primary">Kaydet</button>
    <a href="{{ route('products.index') }}" class="btn btn-link">İptal</a>
</form>
@endsection
