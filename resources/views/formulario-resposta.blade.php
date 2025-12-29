@extends('layouts.app')

@section('title', 'Dados enviados')

@section('content')
    <h1>Dados recebidos</h1>

    <p><strong>Nome:</strong>{{ $nome }}</p>
    <p><strong>Email:</strong>{{ $email }}</p>


@endsection