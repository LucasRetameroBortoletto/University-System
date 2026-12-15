<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <h2>Faça login para continuar</h2>
    <?php if(isset($erros)): ?>
        <?php foreach($erros as $e): ?>
            <p> <?= htmlspecialchars($e); ?> </p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form action="/user/login" method="POST">
        <label for="email">Email: </label>
        <input type="email" name="email" required>
        <label for="password">Senha: </label>
        <input type="password" name="password" required>

        <button type="submit">Entrar</button>
    </form>

    <a href="/user/cadastro">Cadastrar</a>
    <br>
    <a href="/home/index">voltar|home</a>
</body>
</html>