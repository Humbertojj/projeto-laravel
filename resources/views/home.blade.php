@extends('layouts.app')
@section('title', 'Página Inicial')

@section('content')
    <h1>Bem vindo, {{ $nome }} </h1>
    <p>Curso: {{$curso}} </p>

    <p>
        <a href="{{ route('cliente.mostrar', 10)}}">
            Ver cliente 10
        </a>
        <a href="{{ route('produto.mostrar', 12)}}">
            Ver produto 12
        </a>

    </p>
@endsection