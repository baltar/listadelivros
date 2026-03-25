<html>
<head>
    <title>Criar Livro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1>Cadastrar Livro</h1>

    <form action="/livros" method="POST">
        @csrf
        <input type="text" name="titulo" placeholder="Título" class="form-control mb-2">
        <input type="text" name="autor" placeholder="Autor">
        <input type="text" name="ano" placeholder="Ano">
        <button type="submit" class="btn btn-sucess">Enviar!</button>
    </form>
</body>
</html>