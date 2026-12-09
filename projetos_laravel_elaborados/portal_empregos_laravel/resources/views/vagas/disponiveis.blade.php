<h1>Vagas de Emprego</h1>

@if (session('success'))
<p>{{ session('success') }}</p>
@endif

@if(session('error'))
<p>{{session('error')}}</p>
@endif

@if ($errors->any())

<div>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>

@endif

<!-- Formulário de pesquisa de vagas -->
<form action="{{ route('vagas.disponiveis') }}" method="GET">

    <div>
        <label for="titulo">Pesquisar vaga:</label>

        <input
            type="text"
            name="titulo"
            id="titulo"
            placeholder="Digite o título da vaga"
            value="{{ old('titulo', request('titulo')) }}">
    </div>

    <div>
        <label for="localizacao">Localização:</label>

        <input
            type="text"
            name="localizacao"
            id="localizacao"
            placeholder="Digite uma cidade ou região"
            value="{{ old('localizacao', request('localizacao')) }}">
    </div>

    <div>
        <label for="salario_min">Salário mínimo:</label>

        <input
            type="number"
            name="salario_min"
            id="salario_min"
            min="0"
            step="0.01"
            placeholder="Ex.: 2000"
            value="{{ old('salario_min', request('salario_min')) }}">
    </div>

    <div>
        <label for="salario_max">Salário máximo:</label>

        <input
            type="number"
            name="salario_max"
            id="salario_max"
            min="0"
            step="0.01"
            placeholder="Ex.: 5000"
            value="{{ old('salario_max', request('salario_max')) }}">
    </div>

    <button type="submit">
        Pesquisar
    </button>

    <a href="{{ route('vagas.disponiveis') }}">
        Limpar pesquisa
    </a>

</form>

<hr>

@if ($vagas->isEmpty())

@if (request()->anyFilled([
'titulo',
'localizacao',
'salario_min',
'salario_max'
]))

<p>Nenhuma vaga encontrada para os filtros informados.</p>

@else

<p>Não há vagas disponíveis no momento.</p>

@endif

@else

<h3>Vagas Disponíveis</h3>

<p>
    Exibindo {{ $vagas->firstItem() }}
    a {{ $vagas->lastItem() }}
    de {{ $vagas->total() }} vagas encontradas.
</p>

@foreach ($vagas as $vaga)

<div>
    <h2>{{ $vaga->titulo }}</h2>

    <p>
        <strong>Status:</strong>
        {{ $vaga->statusVaga->status }}
    </p>

    <p><strong>Localização:</strong> {{$vaga->localizacao}}</p>

    <p><strong>Salário:</strong>

        @if ($vaga->salario !== null)
        R$ {{ number_format($vaga->salario, 2, ',', '.') }}
        @else
        Não informado
        @endif
    </p>

    <p>
        <strong>Data de publicação:</strong>
        {{ $vaga->created_at }}
    </p>

    <a href="{{ route('vagas.detalhes', $vaga) }}">
        Ver detalhes
    </a>

    <br><br>

</div>

<hr>

@endforeach

<div>
    {{ $vagas->links() }}
</div>

@endif