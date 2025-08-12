<!DOCTYPE html>
<html lang="pt-br">
<head>
    @include('modulos.head')
</head>
<body>
    @component('modulos.header', [
        'usuario' => $usuario
        ])
    @endcomponent
    <div class="container">
        <h1>Editar Aviso</h1>
        <form action="{{ route('api.editar_aviso') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ @$id }}">
            <x-formulario label="Título" name="titulo" id="titulo" type="text" :value="$titulo ?? ''" />
            <x-formulario label="Descrição" name="descricao" id="descricao" type="textarea" :value="$descricao ?? ''" />
            <x-formulario label="Link da Matéria" name="link" id="link" type="text" :value="$link ?? ''" />    
            @if(!empty($imagem))
                <p style="background-color: beige">Imagem atual: {{ $imagem }}</p>
            @endif
            <x-formulario label="Imagem nova" name="imagem" id="imagem" type="file" />
            <x-botao_submit value="Atualizar" cor="primary" />
        </form>
    </div>
    @include('modulos.footer')
</body>
</html>
