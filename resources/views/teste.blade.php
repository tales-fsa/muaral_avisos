@extends('modulos.teste')

@section('titulo', 'Pagina de teste')

@section('titulo_pagina', 'Pagina 1')

@section('conteudo')
  <h2>Conteudo da pagina 1</h2>
  <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Soluta vitae iste illum atque autem nesciunt aliquam harum distinctio fugit,
    modi velit repudiandae totam veritatis, optio consequuntur a hic! Dolore, reprehenderit!</p>
@endsection

<x-card_teste>
   <x-slot name="title">
        Aqui é um card de teste
   </x-slot>
   <x-slot name="slot">
    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Molestias illum, tempora unde labore aspernatur ea porro cupiditate dolores nihil odit. Quibusdam possimus
    assumenda cupiditate alias, laboriosam nam consectetur! Perspiciatis, facilis.
   </x-slot>
</x-card_teste>

<x-card_teste>
    <x-slot name="title">
         Aqui é um card de teste 2
    </x-slot>
    <x-slot name="slot">
       teste 2
    </x-slot>
 </x-card_teste>

 <x-card_teste>
    <x-slot name="titulo_aviso">
        Título
    </x-slot>
 </x-card_teste>

{{-- comentario blade --}}
<!-- comentario html -->






{{-- @extends('modulos.teste')

@section('titlo', 'Pagina de teste 1')

@section('contedo')
    <h2>Bem vindo 1</h2>
    <p>Pagina 1 de teste</p>
@endsection --}}

{{-- <x-card_teste>
    <x-slot name="title">
        Aviso
    </x-slot>

    Contedo
</x-card_teste> --}}
{{-- <!DOCTYPE html>
<html lang="en">

<head>
    @include('modulos.head')
</head>

<body>
    <h1> {{ $nome }} </h1>
    <p> {!! $mensagem !!} </p>

    @if ($idade >= 18)
    <p>Paga inteira.</p>
    @elseif ($idade >= 12)
    <p>Paga meia.</p>
    @else
    <p>Criança não paga</p>
    @endif

    <ul>
        @foreach($produtos as $produto)
        <li> {{ $produto }} </li>
        @endforeach
    </ul>

    <h2>Laço for</h2>
    <ul>
        @for($i = 0; $i < count($produtos); $i++)
            <li> {{ $produtos[$i] }} </li>
            @endfor
    </ul>

    @php
    $i = 0;
    @endphp
    <h2>Laço While</h2>
    <ul>
        @while($i < count($produtos))
            <li> {{ $produtos[$i] }} </li>
            @php
            $i++;
            @endphp
            @endwhile
    </ul>
</body>

</html> --}}
