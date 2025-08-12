<?php

namespace Tests\Feature;

use App\Models\Aviso;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvisoTest  extends TestCase
{
    use  RefreshDatabase;//garante que o banco seja limpo durante os testes
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
         // Simula storage "falso" para evitar mexer no disco real
         Storage::fake('public');

         // 1. Criar usuário e logar
         $user = Usuario::factory()->create();
         $user = Usuario::first();
         $this->actingAs($user);
 
         // 2. Criar dados de teste
         $dados = [
             'titulo' => 'Meu aviso',
             'descricao' => 'Descrição teste',
             'link' => 'https://exemplo.com',
             'imagem' => UploadedFile::fake()->image('foto.jpg')
         ];
 
         // 3. Enviar requisição POST
         $response = $this->post(route('api.cadastro_avisos'), $dados);
 
         // 4. Verificar se redirecionou para home
         $response->assertRedirect(route('home'));
 
         // 5. Verificar se o registro foi salvo no banco
         $this->assertDatabaseHas('avisos', [
             'titulo' => 'Meu aviso',
             'id_usuario' => $user->id
         ]);
 
         // 6. Pegar o aviso criado
         $aviso = Aviso::first();
 
         // 7. Verificar se o arquivo foi armazenado no storage falso
         Storage::disk('public')->assertExists($aviso->imagem);
    }
}
