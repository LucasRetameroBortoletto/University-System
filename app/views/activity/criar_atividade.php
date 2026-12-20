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
    <form method="POST" action="/activity/criarAtividade">
        <label for="title">Titulo: </label>
        <input type="text" name="title" id="title" required >
        <label for="description">Descrição: </label>
        <textarea name="description" id=""></textarea required >
        <label for="Prazo">Prazo: </label>
        <input type="datetime-local" name="due_date" required >
        <label for="max_grade">Nota maxima: </label>
        <input type="number" name="max_grade" value="100" required >
        <br>
        <label for="file">Material auxiliar / atividade:</label>
        <input type="file" id="file">
        <br>    

        <button type="submit">Salvar</button>
    </form>
    <a href="/home/professor">Voltar para Home</a>
</body>
</html>