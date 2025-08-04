<?php

namespace App\Http\Controllers;

use App\Models\PreIncric;
use App\Models\Level;
use App\Models\Classe;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\PreInscricaoRequest;

class PreInscricaoController extends Controller
{
    // Exibe o formulário inicial
public function create()
{
    $classes = Classe::orderBy('nome')->get();
    $cursos = Curso::orderBy('nome')->get();
    
    return view('pre-inscricao', [
        'classes' => $classes,
        'cursos' => $cursos,
        'iniciacao' => ['id' => 0, 'nome' => 0] // Valor especial para iniciação
    ]);
}

public function createFromCourse(Curso $curso)
{
    // Obter apenas classes do ensino médio (10ª em diante)
    $classes = Classe::where('id_nivel', 4) // Assumindo que 2 é o ID do nível "Ensino Médio"
                   ->where('nome', '>=', 10)
                   ->orderBy('nome')
                   ->get();

    return view('preInscricaoCurso', [
        'curso' => $curso,
        'classes' => $classes
    ]);
}
    // No método store
public function store(PreInscricaoRequest $request)
{
    try {
        
        $dados = $request->validated();
        
          if ($dados['classe_id'] == 1) {
        $dados['nivel_id'] = 1; // Define manualmente o nível de iniciação
    }else {
    // Obtém o nível da classe selecionada
    $dados['nivel_id'] = Classe::findOrFail($dados['classe_id'])->id_nivel;
}
        // Debug: verifique os dados recebidos
        \Log::debug('Dados submetidos:', $dados);
        
        // Processar uploads
        if ($request->hasFile('documento_cedula')) {
            $dados['documento_cedula_path'] = $this->uploadDocumento(
                $request->file('documento_cedula'), 
                'cedulas'
            );
        }
        
        if ($request->hasFile('certificado_anterior')) {
            $dados['certificado_anterior_path'] = $this->uploadDocumento(
                $request->file('certificado_anterior'), 
                'certificados'
            );
        }
        
        // Debug: verifique os dados antes de criar
        \Log::debug('Dados antes de criar:', $dados);
        
        // Criar pré-inscrição
        $preInscricao = PreIncric::create($dados);
        
        // Debug: verifique se o modelo foi criado
        \Log::debug('Pré-inscrição criada:', $preInscricao->toArray());
        
        return redirect()->route('pre-inscricao.confirmacao', $preInscricao)
                         ->with('success', 'Pré-inscrição realizada com sucesso!');
                         
    } catch (\Exception $e) {
        \Log::error("Erro ao salvar pré-inscrição: " . $e->getMessage());
        
        return back()
            ->withInput()
            ->withErrors([
                'error' => 'Erro ao salvar os dados. ' . 
                ( config('app.debug') ? $e->getMessage() : 'Tente novamente.'
             )]) ;
    }
}

// Validação do BI via API externa
public function validarBi(Request $request)
{
    $request->validate([
        'bi_numero' => 'required|string|min:9|max:20|regex:/^[0-9A-Z]+$/'
    ]);

    try {
        $numeroBi = $request->input('bi_numero');
        $url = "https://consulta.edgarsingui.ao/consultar/" . urlencode($numeroBi);

        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->timeout(20)->get($url);

        \Log::debug("Resposta da API de BI:", [
            'url' => $url,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        // Verifica se a requisição foi bem sucedida
        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao consultar o BI',
                'api_error' => $response->json()['message'] ?? 'Erro desconhecido',
            ], $response->status());
        }

        $data = $response->json();

        // Verifica se há erro na resposta da API
        if ($data['error'] ?? true) {
            return response()->json([
                'success' => false,
                'message' => 'BI inválido ou não encontrado',
            ], 400);
        }

        // Formata os dados de acordo com a estrutura da resposta
        return response()->json([
            'success' => true,
            'data' => [
                'nome' => $data['name'] ?? '',
                'mae' => $data['mae'] ?? '',
                'pai' => $data['pai'] ?? '',
                'data_nascimento' => $data['data_de_nascimento'] ?? null,
                // Campos adicionais que podem ser úteis
                'emitido_em' => $data['emitido_em'] ?? null,
                'tipo' => $data['type'] ?? null
            ]
        ]);

    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        \Log::error("Timeout na API de BI: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Serviço de validação não respondeu a tempo',
        ], 504);

    } catch (\Exception $e) {
        \Log::error("Erro na API de validação de BI: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erro ao validar o BI',
            'technical' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

    // Carrega classes por nível (AJAX)
public function getClassesPorNivel($nivelId)
{
    $classes = Classe::where('id_nivel', $nivelId)
                    ->orderBy('nome') // Ordena pelo número da classe
                    ->get(['id', 'nome']); // Seleciona apenas id e nome (número)
    
    return response()->json($classes);
}

    // Página de confirmação
    public function confirmacao(PreIncric $preInscricao)
    {
        return view('confirmacao', compact('preInscricao'));
    }

    // Helper para upload de documentos
    private function uploadDocumento($file, $pasta)
    {
        return $file->store("documentos/{$pasta}", 'public');
    }
}