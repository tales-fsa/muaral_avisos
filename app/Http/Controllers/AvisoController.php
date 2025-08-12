<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Aviso;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AvisoController extends Controller
{
    public function cadastro()
    {
        return view('avisos.cadastrar', ['usuario' => Auth::user()]);
    }

    public function postCadastro(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'link' => 'nullable|url',
            'imagem' => 'nullable|image|mimes:jpeg,png,gif,svg|max:2048',
        ]);
        $usuario = Auth::user(); 
        $dados = [
            'titulo' => $request->input('titulo'),
            'descricao' => $request->input('descricao'),
            'link' => $request->input('link'),
            'id_usuario' => $usuario->id
        ];
        
        session(['key' => 'valor']);
        try {
            if ($request->hasFile('imagem')) {
                // dd('oi');
                $path = $request->file('imagem')->store('avisos', 'public');
                $dados['imagem'] = $path;
            }

            $aviso = Aviso::create($dados);
            $aviso->save();

            return redirect(route('home'))->with('msg', 'Cadastro realizado com sucesso!');
        } catch (Exception $e) {
            return back()->withInput($dados)->with('error', 'Erro ao cadastrar o aviso: ' . $e->getMessage());
        }
    }

    public function edicao($id)
    {
        $aviso = Aviso::find($id);

        return view('avisos.editar', [
            'usuario' => Auth::user(),
            'id' => $aviso->id,
            'titulo' => $aviso->titulo,
            'descricao' => $aviso->descricao,
            'link' => $aviso->link,
            'imagem' => $aviso->imagem
        ]);
    }

    public function postEdicao(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:avisos,id',
                'titulo' => 'required|string|max:255',
                'descricao' => 'nullable|string',
                'link' => 'nullable|url',
                'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);
            // dd('oi');
        
            $aviso = Aviso::findOrFail($request->input('id'));

            $aviso->titulo = $request->input('titulo');
            $aviso->descricao = $request->input('descricao');
            $aviso->link = $request->input('link');   
            // Se o usuário enviou uma nova imagem:
            if ($request->hasFile('imagem')) {
                // Remove imagem antiga, se desejar (opcional)
                if ($aviso->imagem && Storage::disk('public')->exists($aviso->imagem)) {
                    Storage::disk('public')->delete($aviso->imagem);
                }

                $path = $request->file('imagem')->store('avisos', 'public');
                $aviso->imagem = $path;
            }

            $aviso->save();

            return redirect(route('home'))->with('msg', 'Edição realizada com sucesso!');
        } catch (Exception $e) {
            return back()->with('error', 'Erro ao editar o aviso: ' . $e->getMessage());
        }
    }

    public function delete($id){
        try{
            Aviso::destroy($id);

            return redirect(route('home'))->with('success', 'Aviso deletado com sucesso!');
        }catch(Exception $e){
            return back()->with('error', 'Erro ao deletar o aviso: ' . $e->getMessage());
        }
    }  

    public function montarDadosCadastro($request, $usuario)
    {
        return [
            'titulo' => $request->input('titulo'),
            'descricao' => $request->input('descricao'),
            'link' => $request->input('link'),
            'id_usuario' => $usuario->id
        ];
    }
}
