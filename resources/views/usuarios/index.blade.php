<!DOCTYPE html>
<html lang="pt-br">
<head>
    @include('modulos.head')
</head>
<body>
    <header class=" mb-4 d-flex justify-content-between align-items-center p-3">
        @include('modulos.header')

        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-lg" href="{{ route('view.usuarios_cadastro') }}">Cadastrar Usuário</a>
            <a class="btn btn-outline-secondary btn-lg" href="{{ route('home') }}">Avisos</a>
        </div>
    </header>
    <div class="container">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#Id</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id }}</td>
                        <td>{{ $usuario->nome }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-warning d-flex align-items-center gap-1 fs-7" href="{{ route('view.editar_usuario', $usuario->id) }}">
                                    <span class="material-symbols-outlined">open_in_new</span>Editar
                                </a>
                                <a class="btn btn-sm btn-danger d-flex align-items-center gap-1 fs-7" href="/processos/usuarios/exclusao/{{ $usuario->id }}">
                                    <span class="material-symbols-outlined">edit_square</span>Excluir
                                </a>
                            </div>
                        </td>
                    </tr>

                @endforeach
            </tbody>
        </table>
    </div>
    @include('modulos.footer')
</body>
</html>
