<html>
<head>
    <title>Livros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1>Lista de livros</h1>

    <a href="/livros/criar" class="btn btn-primary mb-3">Cadastrar novo livro</a>

    <table class="table table-bordered">
        <tr>
            <th>Titulo</th>
            <th>Autor</th>
            <th>Ano</th>
        </tr>
        @foreach ( $livros as $livro )
        <tr>
            <td>{{ $livro->titulo }}</td>
            <td>{{ $livro->autor }}</td>
            <td>{{ $livro->ano }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>