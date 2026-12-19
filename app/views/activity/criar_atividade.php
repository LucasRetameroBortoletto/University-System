<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criação de atividades</title>
</head>
<body>
    <h2>Area do professor - Criação de atividades</h2>
    <br>
    <form method="POST" action="/acitivity/criarAtividade">
        <label for="title">Titulo: </label>
        <input type="text" name="title" id="title">
        <label for="description">Descrição</label>
        <textarea name="" id=""></textarea>
        <label for="Prazo"></label>
    </form>
    <!--
    $title = $_POST['title'] ?? '';
        $title = trim($title);
        $description = $_POST['description'] ?? '';
        $description = trim($description);
        $due_date = $_POST['due_date'] ?? '';
        $max_grade = $_POST['max_grade'] ?? '';
    -->
</body>
</html>