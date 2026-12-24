<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>relatório de cursos</title>
</head>
<body>
    <h2>Atividades</h2>
    <a href="/home/student">Voltar Home</a>
    <br>
    <form method="GET "action="/activity/exibir">
    <label for="filter">Filtrar atividades</label>
            <select name="filtro">
                <option value="AP">Pendentes</option>
                <option value="AE" <?= ($_GET['filtro'] ?? '') === 'AE' ? 'selected' : '' ?>>Entregues</option>
            </select>
            <button type="submit">Filtrar</button>
    </form>
    <br>

    <?php if(!empty($dados)): ?>
        <?php foreach($dados as $c): ?>
            <?php $data_created = new DateTime($c['created_at']) ?>
            <?php $due_date = new DateTime($c['due_date']); ?>

            <h3> <?= htmlspecialchars($c['title']); ?></h3>
        
            <p> Adicionada em: <?= htmlspecialchars($data_created->format('d/m/Y H:i'))?> || <strong> Data de conclusão: </strong><?= htmlspecialchars($due_date->format('d/m/Y H:i')); ?></p>
            <p> Descrição: <?= htmlspecialchars(mb_strimwidth($c['description'], 0, 50, "...")); ?> </p>
            <p>Nota maxima: <?= htmlspecialchars($c['max_grade']); ?></p>

                <?php if(isset($_GET['filtro'])): if($_GET['filtro'] === 'AE'): ?>
                    <p><strong>Nota desta atividade: <?= htmlspecialchars($c['grade'] ?? 'Ainda não corrigido');?></strong></p>
                <?php endif; ?>
                <?php endif; ?>
            <a href="/activity/detalhesAtividade/<?= htmlspecialchars($c['id']);?>">Ver atividade completo</a>
            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <h2>Pelo visto você não possui nenhuma atividade pendente</h2>
    <?php endif; ?>
</body>
</html>