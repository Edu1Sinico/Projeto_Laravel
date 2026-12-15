<h1>Dashboard do Candidato</h1>

<p><strong>Total de candidaturas:</strong> {{ $total }}</p>

<p><strong>Pendentes:</strong> {{ $pendentes }}</p>

<p><strong>Aprovadas:</strong> {{ $aprovadas }}</p>

<p><strong>Rejeitadas:</strong> {{ $rejeitadas }}</p>

<p><strong>Desistências:</strong> {{ $desistencias }}</p>

<hr>

<a href="{{ route('inscricoes.index') }}">
    Minhas candidaturas
</a>

<br><br>

<a href="{{ route('vagas.disponiveis') }}">
    Pesquisar vagas
</a>

<br><br>

<form action="{{ route('usuarios.logout') }}" method="POST">
    @csrf

    <button type="submit">
        Sair
    </button>
</form>