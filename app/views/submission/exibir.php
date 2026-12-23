<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devoluções</title>
</head>
<body>
    <h2>Atividades entregues</h2>

    <?php var_dump($dados); ?>

    <?php if(empty($dados)): ?>
       <p>Parece que não ha nenhuma devolutiva</p>
    <?php else: ?>
        <?php foreach($dados as $d): ?>
            <h3>Estudante: <?= htmlspecialchars($d['name']); ?></h3>
            <?php $data_entrega = new DateTime($d['submitted_at']); ?>
            <p>Data de entrega: <?= htmlspecialchars($data_entrega -> format('d/m/Y H:i')); ?></p>
            <p>Descrição: <?= htmlspecialchars($d['description']); ?></p>
            <a href="/submission/download/<?= htmlspecialchars($d['activities_id']);?>/?student=<?= $d['student_id'] ?>">Baixar envio</a>

            <form action="/submission/submitGrade/<?= htmlspecialchars($d['activities_id']);?>" method="post">
                <input type="number" required>
                <button type="submit">Atribuir</button>
            </form>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>