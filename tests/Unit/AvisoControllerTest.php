<?php

namespace Tests\Unit;

use App\Http\Controllers\AvisoController;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\TestCase;

class AvisoControllerTest extends TestCase
{
    public function testMontarDadosCadastro()
    {
        $controller = new AvisoController();

        // Mock simples de Request usando um array para input()
        $request = new class {
            public function input($key)
            {
                $dados = [
                    'titulo' => 'Teste',
                    'descricao' => 'Descrição teste',
                    'link' => 'https://exemplo.com',
                ];
                return $dados[$key] ?? null;
            }
        };

        // Mock simples do usuário com id
        $usuario = new class {
            public $id = 123;
        };

        $dados = $controller->montarDadosCadastro($request, $usuario);

        $this->assertEquals('Teste', $dados['titulo']);
        $this->assertEquals('Descrição teste', $dados['descricao']);
        $this->assertEquals('https://exemplo.com', $dados['link']);
        $this->assertEquals(123, $dados['id_usuario']);
    }
}
