<!DOCTYPE html>
<html lang="pt-br">
<head>
    @include('modulos.head')
    <style>
        .pagina-erro {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 75vh;
            text-align: center;
        }

        .pagina-erro h1 {
            font-size: 30px;
            font-weight: bold;
            color: #dc3545;
        }

        .pagina-erro h2 {
            font-size: 25px;
            margin-bottom: 1rem;
        }

        .pagina-erro p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    @include('modulos.header', ['usuario' => $usuario ?? null])

    <div class="container pagina-erro">
        <h1>404</h1>
        <h2>Página não encontrada</h2>
        <p>A página que você tentou acessar não existe ou foi removida.</p>
        <a href="{{ route('home') }}"  class="btn btn-primary">
            Voltar para a página inicial
        </a>
    </div>

    @include('modulos.footer')
</body>
</html>
