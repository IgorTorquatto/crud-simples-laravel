@extends('layouts.app')

@section('content')
<h1>Editar Produto</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('produtos.update', $produto->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nome:</label><br>
    <input type="text" name="nome" value="{{ old('nome', $produto->nome) }}"><br><br>

    <label>Preço:</label><br>
    <input type="text" name="preco" value="{{ old('preco', $produto->preco) }}"><br><br>

    <button type="submit">Atualizar</button>
</form>

<a href="{{ route('produtos.index') }}">Voltar</a>
@endsection
