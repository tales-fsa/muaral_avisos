<header>
  <div class="d-flex mb-2 p-2 justify-content-around align-items-center">
    <div>
      @if($usuario)
        <a href="{{ route('view.editar_usuario') }}" style="text-decoration: none;color:rgb(119, 116, 116);">Usuário: {{ $usuario->nome }}</a>
      @endif
    </div>
    <div>
      <h1><a href="{{ route('home') }}" style="text-decoration: none;color:black;">Mural de Avisos</a></h1>
    </div>
    <div>
      <nav class="header-nav">
        @if($usuario)
          @if($usuario && Route::currentRouteName() !== 'view.avisos_cadastro')
            <a class="btn btn-outline-secondary btn-lg" href="{{ route('view.avisos_cadastro') }}">Cadastrar Aviso</a>
          @endif
          <a class="btn btn-outline-secondary btn-lg" href="{{ route('logout') }}">Sair</a>
        @else
          <a class="btn btn-outline-secondary btn-lg" href="{{ route('login') }}">Login</a>
          <a class="btn btn-outline-secondary btn-lg" href="{{ route('view.usuarios_cadastro') }}">Cadastre-se</a>
        @endif
      </nav>
    </div>
  </div>
</header>
  
@component('modulos.alert')
@endcomponent
