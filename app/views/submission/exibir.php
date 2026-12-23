<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devoluções</title>
</head>
<body>
    <h2>Atividades entregues</h2>

    <form method="GET "action="/submission/exibir">
    <label for="filter">Filtrar devolutivas </label>
            <select name="filtro">
                <option value="NA">Notas não atribuidas</option>
                <option value="TD" <?= ($_GET['filtro'] ?? '') === 'TD' ? 'selected' : '' ?>>Todas</option>
            </select>
            <button type="submit">Filtrar</button>
    </form>

    <?php if(empty($dados)): ?>
       <p>Parece que não ha nenhuma devolutiva</p>
    <?php else: ?>
        <?php foreach($dados as $d): ?>
            <h3>Estudante: <?= htmlspecialchars($d['name']); ?></h3>
            <?php $data_entrega = new DateTime($d['submitted_at']); ?>
            <p>Data de entrega: <?= htmlspecialchars($data_entrega -> format('d/m/Y H:i')); ?></p>
            <p>Descrição: <?= htmlspecialchars($d['description']); ?></p>
            <a href="/submission/download/<?= htmlspecialchars($d['activities_id']);?>/?student=<?= $d['student_id'] ?>">Baixar envio</a>

            <form action="/submission/devolutiva/" method="post">
                <label for="grade">Devolutiva da nota: </label>
                <input type="number" id="grade" name="grade" required>
                <input type="hidden" name="id_atividade" value="<?= htmlspecialchars($d['activities_id']);?>">
                <input type="hidden" name="id_student" value="<?= htmlspecialchars($d['student_id']);?>">
                <button type="submit">Atribuir</button>
            </form>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>