
<div class="container mt-4">
    <h2>Cadastrar Novo Aluno</h2>
    <hr>

    {{-- Mensagens de erro --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulário --}}
    <form action="{{ route('alunos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nome" class="form-label">Nome:</label>
            <input type="text" name="nome" id="nome" class="form-control" required>
        </div>

       <div class="mb-3">
    <label for="email" class="form-label">E-mail:</label>
    <input 
        type="email" 
        name="email" 
        id="email" 
        class="form-control" 
        required 
        pattern="^[^\s@]+@[^\s@]+\.[^\s@]+$"
        title="Digite um e-mail válido (ex: nome@exemplo.com)"
        placeholder="exemplo@dominio.com"
    >
    <div class="form-text text-muted">
        Informe um e-mail válido. Ex: <em>seunome@empresa.com</em>
    </div>
        </div>


        <div class="mb-3">
            <label for="idade" class="form-label">Idade:</label>
            <input type="number" name="idade" id="idade" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Voltar</a>
    </form>
</div>

