<?php $title = 'Detalhes da Disciplina'; ?>
<section class="container my-5">
    <h1 class="display-5 fw-bold mb-4"><?php echo htmlspecialchars($disciplina['nome']); ?></h1>
    <p class="lead mb-5"><?php echo htmlspecialchars($disciplina['descricao']); ?></p>
    <p><strong>Professor:</strong> <?php echo htmlspecialchars($disciplina['professor_nome']); ?></p>
    <p><strong>Dias de Aulas:</strong> <?php echo htmlspecialchars($disciplina['dias_aulas']); ?></p>
    <a href="<?php echo BASE_URL; ?>/aluno/disciplinas" class="btn btn-primary">Voltar</a>
</section>