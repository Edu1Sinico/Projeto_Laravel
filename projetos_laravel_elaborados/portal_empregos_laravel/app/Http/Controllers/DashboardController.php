<?php

namespace App\Http\Controllers;

use App\Models\Inscricao;
use App\Models\Vaga;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Função para puxar informações das candidaturas dos candiatos
    public function candidato()
    {
        // Busca as inscrições do candidato autenticado
        $inscricoes = Inscricao::where('idCandidato', Auth::id())
            ->with('statusInscricao')
            ->get();

        // Indicadores do dashboard
        $total = $inscricoes->count();

        $pendentes = $inscricoes
            ->where('statusInscricao.status', 'Pendente')->count();

        $aprovadas = $inscricoes
            ->where('statusInscricao.status', 'Aprovado')->count();

        $rejeitadas = $inscricoes
            ->where('statusInscricao.status', 'Rejeitado')->count();

        $desistencias = $inscricoes
            ->where('statusInscricao.status', 'Desistência')->count();

        return view('dashboards.candidato', compact(
            'total',
            'pendentes',
            'aprovadas',
            'rejeitadas',
            'desistencias'
        ));
    }

    // Função para exibir informações das vagas para a empresa
    public function empresa()
    {
        // Busca as vagas da empresa autenticada
        $vagas = Vaga::where('idEmpresa', Auth::id())
            ->with('statusVaga')
            ->get();

        // Indicadores das vagas
        $totalVagas = $vagas->count();

        $vagasDisponiveis = $vagas
            ->where('statusVaga.status', 'Disponível')->count();

        $vagasIndisponiveis = $vagas
            ->where('statusVaga.status', 'Indisponível')->count();

        // Busca as inscrições relacionadas às vagas da empresa
        $inscricoes = Inscricao::whereIn('idVaga', $vagas->pluck('id'))
            ->with('statusInscricao')
            ->get();

        // Indicadores das inscrições
        $totalInscricoes = $inscricoes->count();

        $pendentes = $inscricoes
            ->where('statusInscricao.status', 'Pendente')->count();

        $aprovadas = $inscricoes
            ->where('statusInscricao.status', 'Aprovado')->count();

        $rejeitadas = $inscricoes
            ->where('statusInscricao.status', 'Rejeitado')->count();

        $desistencias = $inscricoes
            ->where('statusInscricao.status', 'Desistência')->count();

        return view('dashboards.empresa', compact(
            'totalVagas',
            'vagasDisponiveis',
            'vagasIndisponiveis',
            'totalInscricoes',
            'pendentes',
            'aprovadas',
            'rejeitadas',
            'desistencias'
        ));
    }
}
