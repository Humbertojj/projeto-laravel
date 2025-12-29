@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
    <h1>Produtos</h1>
    <h2>Código do produto: {{ $id }}</h2>
    <p>Funcionário responsável: {{ $nome }} </p>
@endsection;