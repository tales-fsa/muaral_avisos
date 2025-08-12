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
        <h1>Cadastro de Aviso</h1>
        <form action="{{ route('api.cadastro_avisos') }}" method="post" enctype="multipart/form-data">
            @csrf
            <x-formulario label="Título" name="titulo" id="titulo" type="text" value="" />
            <x-formulario label="Descrição" name="descricao" id="descricao" type="textarea" value="" />
            <x-formulario label="Link da Matéria" name="link" id="link" type="text" value="" />
            <x-formulario label="Imagem do aviso" name="imagem" id="imagem" type="file" />
            <x-botao_submit value="Cadastrar" cor="primary" />
        </form>
    </div>
    @include('modulos.footer')
</body>

</html>
