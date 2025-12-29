@extends('layouts.app')

@section('title', 'Formulário')

@section('content')
    <h1>Formulário de Teste</h1>
    @if ($errors->any())
    <div style="background:#fee; padding:10px; border:1px solid red;">
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif


    <form method="POST" action="{{route('formulario.enviar')}} " >
        @csrf

        <label>Nome:</label><br />
        <input type="text" name="nome" value="{{old('nome')}}">
        @error('nome')
            <p style="color:red">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Email:</label><br />
        <input type="email" name="email" value="{{old('email')}}">
        @error('email')
            <p style="color:red">{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Enviar</button>
    </form>  
@endsection