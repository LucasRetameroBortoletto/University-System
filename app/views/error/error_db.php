<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>error_db</title>
</head>
<body>
    <h2>Parece que não fui possivel estabelecer uma conexão com o banco de dados</h2>
    <h3>
        <?= $_SESSION['error_db']; unset($_SESSION['error_db']); ?> 
    </h3>
</body>
</html>