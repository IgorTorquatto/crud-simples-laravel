@extends('layouts.app')

@section('content')
<h1>Criar Produto</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('produtos.store') }}" method="POST">
    @csrf
    <label>Nome:</label><br>
    <input type="text" name="nome" value="{{ old('nome') }}"><br><br>

    <label>Preço:</label><br>
    <input type="text" name="preco" value="{{ old('preco') }}"><br><br>

    <button type="submit">Salvar</button>
</form>

<a href="{{ route('produtos.index') }}">Voltar</a>
@endsection
