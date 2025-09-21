@extends('layouts.app')

@section('content')
<h1>Detalhes do Produto</h1>

<p><strong>ID:</strong> {{ $produto->id }}</p>
<p><strong>Nome:</strong> {{ $produto->nome }}</p>
<p><strong>Preço:</strong> R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>

<a href="{{ route('produtos.index') }}">Voltar</a>
@endsection
