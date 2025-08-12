<!DOCTYPE html>
<html lang="pt-br">
<head>
    @include('modulos.head')
</head>
<body>
    
    @include('modulos.header')
    <div class="d-flex gap-2">
        {{-- <a class="btn btn-outline-secondary btn-lg" href="{{ route('view.avisos_cadastro') }}">Cadastrar Aviso</a> --}}
        {{-- <a class="btn btn-outline-secondary btn-lg" href="{{ route('view.usuarios') }}">Usuários</a> --}}
    </div>
    
    <div class="container">
        <br>
        @if($avisos->count() > 0)
            <form action="{{ route('home') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="busca" class="form-control" placeholder="Buscar avisos" value="{{ request('busca') }}">
                    <button class="btn btn-primary" type="submit">Buscar</button>
                    @if(request('busca'))
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Limpar</a>
                    @endif
                </div>
            </form>
            <section class="container-cards">
                @foreach($avisos as $aviso)
                    @component('modulos.card-aviso', ['aviso' => $aviso, 'is_admin' => $is_admin])
                    @endcomponent
                    <hr>
                @endforeach
            </section>
            <div class="d-flex justify-content-center">
                <ul class="pagination pagination-sm">
                    {{ $avisos->links('pagination::bootstrap-4') }}
                </ul>
            </div>
        @else
        <div class="alert alert-warning alert-dismissible fade show d-flex justify-content-between align-items-center" role="alert">
            <div>
                Nenhum resultado encontrado 
                @if(request('busca'))
                    para "<strong>{{ request('busca') }}</strong>".
                @endif
            </div>
            <a href="{{ route('home') }}" class="btn-close" aria-label="Fechar"></a>
        </div>
        @endif
        <br>
        {{-- <form action="{{ route('avisos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <input type="file" name="imagem" class="form-control">
                <button type="submit" class="btn btn-primary">Enviar</button>
            </div>    
        </form> --}}
        {{-- @if (isset($aviso) && $aviso->imagem)
            <img src="{{ asset('storage/app/public/avisos/' . $aviso->imagem) }}" width="120">
        @else
            <em>Sem imagem</em>
        @endif --}}
        {{-- @if(session('imagem_url'))
            <p>Imagem enviada:</p>
            <img src="{{ session('imagem_url') }}" alt="Imagem" width="300">
        @endif --}}
    </div>
    @include('modulos.footer')
</body>
</html>
