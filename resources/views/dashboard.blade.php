<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 60%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        a { text-decoration: none; color: blue; }
        .logout { color: red; }
    </style>
</head>
<body>
    <h2>Bem-vindo, {{ $user->name }}</h2>
    <p>Email: {{ $user->email }}</p>

    <p>
        <a href="{{ route('alunos.create') }}">➕ Novo Aluno</a> | 
        <a href="{{ route('logout') }}" class="logout">🚪 Logout</a>
    </p>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <h3>Seus alunos:</h3>
    @if($alunos->count())
        <table>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Idade</th>
                <th>Ações</th>
            </tr>
            @foreach($alunos as $aluno)
            <tr>
                <td>{{ $aluno->nome }}</td>
                <td>{{ $aluno->email }}</td>
                <td>{{ $aluno->idade }}</td>
                <td>
                    <a href="{{ route('alunos.delete', $aluno->id) }}" onclick="return confirm('Tem certeza que deseja excluir?')">🗑️ Excluir</a>
                </td>
            </tr>
            @endforeach
        </table>
    @else
        <p>Nenhum aluno cadastrado ainda.</p>
    @endif
</body>
</html>
