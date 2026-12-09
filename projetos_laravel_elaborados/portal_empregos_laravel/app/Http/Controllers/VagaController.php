<?php

namespace App\Http\Controllers;

use App\Models\Vaga;
use App\Models\Status_vaga;
use App\Models\Inscricao;
use App\Models\Curriculo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class VagaController extends Controller
{
    // Exibe somente as vagas da empresa autenticada
    public function index()
    {
        // Filtra a vaga de acordo com o ID da empresa autenticada
        $vagas = Vaga::where('idEmpresa', Auth::id())->get();

        // retorna uma view com um resultado das vagas.
        return view('vagas.index', compact('vagas'));
    }

    // Método exclusivo para candidatos (exibi todas as vagas disponíveis)
    public function vagasDisponiveis(Request $request)
    {
        // Validação dos parâmetros de pesquisa
        $request->validate([
            'titulo' => 'nullable|string|max:255',
            'localizacao' => 'nullable|string|max:255',
            'salario_min' => 'nullable|numeric|min:0',
            'salario_max' => 'nullable|numeric|min:0',
        ]);

        // Validação da faixa salarial
        if (
            $request->filled('salario_min') &&
            $request->filled('salario_max') &&
            $request->input('salario_min') > $request->input('salario_max')
        ) {
            return redirect()
                ->route('vagas.disponiveis')
                ->withInput()
                ->withErrors([
                    'salario_max' => 'O salário máximo não pode ser inferior ao salário mínimo.',
                ]);
        }

        // Busca o status disponível
        $statusDisponivel = $this->buscarStatusDisponivel();

        // Construção dinâmica da consulta
        $vagas = Vaga::where('idStatus', $statusDisponivel->id)

            // Pesquisa por título
            ->when(
                $request->filled('titulo'),
                fn($query) => $query->where(
                    'titulo',
                    'ILIKE',
                    '%' . $request->input('titulo') . '%'
                )
            )

            // Filtro por localização
            ->when(
                $request->filled('localizacao'),
                fn($query) => $query->where(
                    'localizacao',
                    'ILIKE',
                    '%' . $request->input('localizacao') . '%'
                )
            )

            // Filtro por salário mínimo
            ->when(
                $request->filled('salario_min'),
                fn($query) => $query->where(
                    'salario',
                    '>=',
                    $request->input('salario_min')
                )
            )

            // Filtro por salário máximo
            ->when(
                $request->filled('salario_max'),
                fn($query) => $query->where(
                    'salario',
                    '<=',
                    $request->input('salario_max')
                )
            )

            // Carrega o relacionamento
            ->with('statusVaga')

            // Ordena pelas vagas mais recentes
            ->orderByDesc('created_at')
            ->orderByDesc('id')

            // Realiza a paginação dos resultados
            ->paginate(10)

            // Preserva os parâmetros da pesquisa
            ->withQueryString();

        return view('vagas.disponiveis', compact('vagas'));
    }

    // Método exclusivo para candidatos (exibi os detalhes das vagas disponíveis)
    public function detalhes(Vaga $vaga)
    {
        $statusDisponivel = $this->buscarStatusDisponivel();

        if ($vaga->idStatus != $statusDisponivel->id) {
            abort(404, 'Vaga não disponível.');
        }

        // Permite filtrar por um status específico para vaga (ex.: desistência -> "candidatar-se novamente")
        $inscricao = Inscricao::where('idCandidato', Auth::id())
            ->where('idVaga', $vaga->id)
            ->with('statusInscricao')
            ->first();

        // Realiza a consulta do currículo
        $curriculo = Curriculo::where('idUsuario', Auth::id())
            ->first();

        return view('vagas.detalhes', compact('vaga', 'inscricao', 'curriculo'));
    }

    // Exibe o formulário de cadastro das vagas
    public function create()
    {
        return view('vagas.create');
    }

    // Função para armazenado as vagas no banco
    public function store(Request $request)
    {
        // Validando os dados
        $dados = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'localizacao' => 'required|string|max:255',
            'salario' => 'nullable|numeric|min:0',
        ]);

        // Buscando o status padrão de uma nova vaga
        $statusDisponivel = $this->buscarStatusDisponivel();

        // Verificando quantas vagas abertas a empresa possui
        $quantidadeVagas = Vaga::where('idEmpresa', Auth::id())
            ->where('idStatus', $statusDisponivel->id)
            ->count();

        // Regra: empresa pode possuir no máximo 10 vagas abertas simultaneamente
        if ($quantidadeVagas >= 10)
            return back()
                ->withInput()
                ->with('error', 'Você já possui o limite de 10 vagas abertas.');

        // Criando a vaga
        Vaga::create([
            'idEmpresa' => Auth::id(),
            'idStatus' => $statusDisponivel->id,
            'titulo' => $dados['titulo'],
            'descricao' => $dados['descricao'],
            'localizacao' => $dados['localizacao'],
            'salario' => $dados['salario'] ?? null,
        ]);

        return redirect()
            ->route('vagas.index')
            ->with('success', 'Vaga cadastrada com sucesso.');
    }

    // Exibir os dados da vaga única
    public function show(Vaga $vaga)
    {
        // Garante que outras empresas não acessem vagas que não pertencem a elas.
        $this->validarProprietario($vaga);

        return view('vagas.show', compact('vaga'));
    }

    // Exibe o formulário para editar a vaga
    public function edit(Vaga $vaga)
    {
        // Garante que outras empresas não acessem vagas que não pertencem a elas.
        $this->validarProprietario($vaga);

        return view('vagas.edit', compact('vaga'));
    }

    // Função de atualização da vaba
    public function update(Request $request, Vaga $vaga)
    {
        // Garante que outras empresas não acessem vagas que não pertencem a elas.
        $this->validarProprietario($vaga);

        $dados = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'localizacao' => 'required|string|max:255',
            'salario' => 'nullable|numeric|min:0',
        ]);

        $vaga->update([
            'titulo' => $dados['titulo'],
            'descricao' => $dados['descricao'],
            'localizacao' => $dados['localizacao'],
            'salario' => $dados['salario'] ?? null,
        ]);

        return redirect()
            ->route('vagas.show', $vaga)
            ->with('success', 'Vaga atualizada com sucesso.');
    }

    // Função para remover a vaga
    public function destroy(Vaga $vaga)
    {
        // Garante que outras empresas não acessem vagas que não pertencem a elas.
        $this->validarProprietario($vaga);

        $vaga->delete();

        return redirect()
            ->route('vagas.index')
            ->with('success', 'Vaga removida com sucesso.');
    }

    // Função para fechar uma vaga
    public function fechar(Vaga $vaga)
    {
        // Garante que outras empresas não acessem vagas que não pertencem a elas.
        $this->validarProprietario($vaga);

        // Buscando o status de fechamento papra uma vaga existente
        $statusIndisponivel = $this->buscarStatusIndisponivel();

        // Verifica se a vaga já foi fechada
        if ($vaga->idStatus == $statusIndisponivel->id) {
            return back()
                ->with('error', 'Esta vaga já está fechada.');
        }

        // Atualiza os status da vaga e sua data de fechamento
        $vaga->update([
            'idStatus' => $statusIndisponivel->id,
            'dataFechamento' => now(),
        ]);

        return redirect()
            ->route('vagas.show', $vaga)
            ->with('success', 'Vaga fechada com sucesso.');
    }

    // FUNÇÕES PRIVADAS PARA EVITAR REDUNDÂNCIAS

    // Função que garante que outras empresas não acessem vagas que não pertencem a elas.
    private function validarProprietario(Vaga $vaga): void
    {
        if ($vaga->idEmpresa != Auth::id()) {
            abort(403, 'Acesso não autorizado.');
        }
    }

    // Buscando o status padrão de uma nova vaga
    private function buscarStatusDisponivel()
    {
        return Status_vaga::where('status', 'Disponível')->firstOrFail();
    }

    // Buscando o status padrão de uma nova vaga
    private function buscarStatusIndisponivel()
    {
        return Status_vaga::where('status', 'Indisponível')->firstOrFail();
    }
}
