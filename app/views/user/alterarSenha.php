<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar senha: </title>
</head>
<body>
    <?php if(!empty($erros)): ?>
    <?php foreach ($erros as $e): ?>
        <p><?= htmlspecialchars($e); ?></p>
    <?php endforeach; ?>
    <?php else: ?>
        <p>Senha alterada com sucesso</p>
    <?php endif; ?>

    <form action="/user/alterarSenha" method="POST">
    <label for="senhaAtual" id="senhaAtual">Senha atual:</label>
    <input type="password" name="senhaAtual" id="senhaAtual" required>
    <br><br>
    <label for="novaSenha1">Nova senha: </label>
    <input type="password" name="novaSenha1" required>

    <label for="novaSenha2">Confirme nova senha: </label>
    <input type="password" name="novaSenha2" required>
        <br><br>
    <button type="submit">Salvar</button>
    </form>
    <a href="/home">Voltar para home</a>
</body>
</html>