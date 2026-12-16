<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro de usuário</title>
</head>
<body>
    <h2>Cadastro de professores</h2>
    <?php if(isset($erros)): ?>
        <?php foreach($erros as $e): ?>
            <p><strong><?= htmlspecialchars($e); ?></strong></p>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php if(isset($success)): ?>
            <p><strong><?= htmlspecialchars($success); ?></strong></p>
    <?php endif; ?>

    <form action="/user/cadastroAdmin" method="POST">
        <label for="name">Nome: </label>
        <input type="text" name="name" value="<?= htmlspecialchars($name); ?>" required>

        <label for="email">Email: </label>
        <input type="email" name="email" value="<?= htmlspecialchars($email); ?>" required>

        <label for="password">Senha: </label>
        <input type="password" name="password" required>

        <label for="role">Tipo de conta:</label>
            <select name="user_role" id="role">
                <option value="select">Selecione</option>
                <option value="admin">Admin</option>
                <option value="professor">Prrofessor</option>
            </select>


        <button type="submit">Salvar</button>
    </form>

    <a href="/home/admin">Voltar|home</a>
</body>
</html>
