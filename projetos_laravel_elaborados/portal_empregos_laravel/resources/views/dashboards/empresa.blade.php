<h1>Dashboard da Empresa</h1>

<h2>Indicadores de Vagas</h2>

<p><strong>Total de vagas:</strong> {{ $totalVagas }}</p>

<p><strong>Disponíveis:</strong> {{ $vagasDisponiveis }}</p>

<p><strong>Indisponíveis:</strong> {{ $vagasIndisponiveis }}</p>

<hr>

<h2>Indicadores de Candidaturas</h2>

<p><strong>Total de candidaturas:</strong> {{ $totalInscricoes }}</p>

<p><strong>Pendentes:</strong> {{ $pendentes }}</p>

<p><strong>Aprovadas:</strong> {{ $aprovadas }}</p>

<p><strong>Rejeitadas:</strong> {{ $rejeitadas }}</p>

<p><strong>Desistências:</strong> {{ $desistencias }}</p>

<hr>

<a href="{{ route('vagas.index') }}">
    Gerenciar minhas vagas
</a>

<br><br>

<a href="{{ route('vagas.create') }}">
    Publicar nova vaga
</a>

<br><br>

<form action="{{ route('usuarios.logout') }}" method="POST">
    @csrf

    <button type="submit">
        Sair
    </button>
</form>