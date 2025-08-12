<?php

use App\Models\Aviso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AvisoController;
use App\Http\Controllers\TesteController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function (Request $request) {
    
    $query = Aviso::query();

    if($request->filled('busca')){
        $query->where('titulo', 'like', "%{$request->busca}%")->orWhere('descricao', 'like', "%{$request->busca}%");
    }

    $avisos = $query->paginate(6)->appends(['busca' => $request->busca]);

    return view('index', [
        'avisos' => $avisos,
        'usuario' => Auth::user(),
        'is_admin' => $request->is_admin
    ]);
})->name('home')->middleware('get_user');

//Route::get('/teste', [TesteController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::prefix('/usuarios')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'getAll'])->name('view.usuarios');
        Route::get('/edicao', [UsuarioController::class, 'edicao'])->name('view.editar_usuario');
        Route::get('/logout', [UsuarioController::class, 'logout'])->name('logout');
    });

    Route::prefix('/avisos')->group(function () {
        Route::get('/cadastro', [AvisoController::class, 'cadastro'])->name('view.avisos_cadastro');
        Route::post('/store', [AvisoController::class, 'store'])->name('avisos.store');

        Route::middleware('admin')->group(function () {
            Route::get('/edicao/{id}', [AvisoController::class, 'edicao'])->name('view.editar_aviso');
            Route::get('/exclusao/{id}', [AvisoController::class, 'delete'])->name('deletar_aviso');
        });
    });

    Route::prefix('/processos')->group(function () {
        Route::prefix('/usuarios')->group(
            function () { 
                Route::put('/edicao', [UsuarioController::class, 'postEdicao'])->name('api.editar_usuario');
                Route::get('/exclusao/{id}', [UsuarioController::class, 'delete'])->name('deletar_usuario');
            }
        );

        Route::prefix('/avisos')->group(
            function () {
                Route::post('/cadastro', [AvisoController::class, 'postCadastro'])->name('api.cadastro_avisos');
                Route::put('/edicao', [AvisoController::class, 'postEdicao'])->name('api.editar_aviso');
            }
        );
    
    });
});

Route::middleware('guest')->group(function () {
    Route::prefix('/usuarios')->group(function () {
        Route::get('/cadastro', [UsuarioController::class, 'cadastro'])->name('view.usuarios_cadastro');
        Route::get('/login', [UsuarioController::class, 'login'])->name('login');
    });

    Route::prefix('processos')->group(function () {
        Route::prefix('/usuarios')->group(function () {
            Route::post('/cadastro', [UsuarioController::class, 'postCadastro'])->name('api.cadastro_usuario');
            Route::post('/login', [UsuarioController::class, 'postlogin'])->name('api.login');
        });
    });
});







