<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function getAll()
    {
        $usuarios = Usuario::all();

        return view('usuarios.index')->with('usuarios', $usuarios);
    }

    public function cadastro()
    {
        return view('usuarios.cadastrar', ['usuario' => Auth::user()]);
    }

    public function postCadastro(Request $request)
    {
        try{
            $credenciais = $request->validate([
                'nome' => 'required|string|max:255',
                'email' => 'required|email|unique:usuarios,email',
                'password' => 'required|string|min:8|max:20'
            ]);

            $credenciais['password'] = Hash::make($credenciais['password']);

            $usuario = Usuario::create($credenciais);
            $usuario->save();

            return redirect(route('login'))->with('msg', 'Cadastro realizado com sucesso!');
        } catch (Exception $e) {
            return 'Erro ao cadstrar o aviso' . $e->getMessage();
        }
    }

    public function edicao()
    {
        $usuario = Auth::user();

        return view('usuarios.editar', [
            'id' => $usuario->id,
            'nome' => $usuario->nome,
            'email' => $usuario->email,
            'usuario' => Auth::user()
        ]);
    }

    public function postEdicao(Request $request)
    {
        try{
            $usuario = Usuario::find($request['id']);
            $usuario->nome = $request->validate(['nome' => 'required'])['nome'];
            $usuario->email = $request->validate(['email' => 'required|email'])['email'];

            if(!empty($request->input('password'))){
                $usuario->password = Hash::make($request->validate(['password' => 'min:8|max:20'])['password']);
            }

            if($usuario->save()){
                $tipo = 'success';
                $msg = 'Usuário atualizado com sucesso!';
            } else {
                $tipo = 'error';
                $msg = 'Erro ao atualizar o usuário';
            }

            return redirect(route('view.usuarios'))->with($tipo, $msg);
        } catch (Exception $e) {
            return redirect(route('view.editar_usuario'))->with('error', 'Erro ao editar o usuário: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            Usuario::destroy($id);

            return redirect(route('view.usuarios'));
        } catch (Exception $e) {
            return 'Erro ao deletar o aviso: ' . $e->getMessage();
        }
    }

    public function login()
    {
        $usuario = Usuario::all();
        if(count($usuario) > 0){
            return view('usuarios.login', ['usuario' => Auth::user()]);
        } else {
            return redirect(route('view.usuarios_cadastro'))->with('msg', 'Não há usuários cadastrados, por favor cadastre um usuário para continuar');
        }
    }

    public function postLogin(Request $request)
    {
        $credenciais = $request->only(['email', 'password']);

        if(Auth::attempt($credenciais)){
            $request->session()->regenerate();

            return redirect(route('home'))->with('msg', 'Login realizado com sucesso!');
        } else {
            return back()->withInput($request->only(['email', 'password']))->with('msg', 'Email ou senha inválidos');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()->with('warning', 'Logout realizado com sucesso!');
    }
}
