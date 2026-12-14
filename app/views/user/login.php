<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <h2>Faça login para continuar</h2>
    <form action="/user/login" method="POST">
        <label for="email">Email: </label>
        <input type="email" name="email" required>
        <label for="password">Senha: </label>
        <input type="password" name="password" required>
    </form>
</body>
</html>