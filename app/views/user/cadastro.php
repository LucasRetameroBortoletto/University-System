<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro de usuário</title>
</head>
<body>
    <h2>Crie uma conta para se matricular</h2>
    <?php if(isset($erros)): ?>
        <?php foreach($erros as $e): ?>
            <p><strong><?= htmlspecialchars($e); ?></strong></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form action="/user/cadastro" method="POST">
        <label for="name">Nome: </label>
        <input type="text" name="name" value="<?= htmlspecialchars($name); ?>" required>

        <label for="email">Email: </label>
        <input type="email" name="email" value="<?= htmlspecialchars($email); ?>" required>

        <label for="password">Senha: </label>
        <input type="password" name="password" required>

        <button type="submit">Salvar</button>
    </form>
    <a href="/home/index">Home</a>
    <br>
    <a href="/user/login">Logar</a>
</body>
</html>
