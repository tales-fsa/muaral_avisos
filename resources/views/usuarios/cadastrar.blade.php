<!DOCTYPE html>
<html lang="pt-br">

<head>
    @include('modulos.head')
</head>

<body>
    @include('modulos.header')
    <div class="container">
        <h1>Cadastro de Usuários</h1>
        <form action="{{ route('api.cadastro_usuario') }}" method="post">
            @csrf
            <x-formulario label="Nome" name="nome" id="nome" type="text" value="" />
            <x-formulario label="Email" name="email" id="email" type="text" value="" />
            <x-formulario label="Senha" name="password" id="password" type="password" value="" />
            <x-botao_submit value="Cadastrar" cor="primary" />
        </form>
    </div>
    @include('modulos.footer')
</body>

</html>
