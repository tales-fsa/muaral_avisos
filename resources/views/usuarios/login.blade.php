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

    <div class="container mt-3">

    <h1 class="text-center">Entrar no Sistema</h1>
    
    <form class="w-50 mx-auto" action="{{ route('api.login') }}" method="post">
      @csrf
      <div class="mb-3">
        <label  class="form-label" for="email">Email</label>
        <input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Senha</label>
        <input class="form-control" type="password" name="password" id="password" value="{{ old('password') }}" required>
      </div>
      <div>
        <input  class="form-control btn btn-primary" type="submit">
      </div>

      <a href="{{ route('view.usuarios_cadastro') }}">Cadastre-se</a>
    </form>
  </div>

  @include('modulos.footer')
</body>
</html>