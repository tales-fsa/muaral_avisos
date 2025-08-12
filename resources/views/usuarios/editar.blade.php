<!DOCTYPE html>
<html lang="pt-br">

<head>
    @include('modulos.head')
</head>

<body>
    @include('modulos.header')
    <div class="container">
        <h1>Editar Usuário</h1>
        <form action="{{ route('api.editar_usuario') }}" method="post">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ @$id }}">
            <x-formulario label="Nome" name="nome" id="nome" type="text" :value="$nome ?? ''" />
            <x-formulario label="Email" name="email" id="email" type="text" :value="$email ?? ''" />
            <x-botao_submit value="Atualizar" cor="primary" />
        </form>
    </div>
    @include('modulos.footer')
</body>

</html>
