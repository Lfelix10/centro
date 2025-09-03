<?php $title = 'Minhas Disciplinas'; ?>
<section class="container my-5">
    <h1 class="display-5 fw-bold mb-4 text-center">Minhas Disciplinas</h1>
    <p class="lead mb-5 text-center">Confira as disciplinas disponíveis para você.</p>

    <div class="row">
        <?php if (isset($disciplinas) && !empty($disciplinas)): ?>
            <?php foreach ($disciplinas as $disciplina): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card feature-card p-4 h-100">
                        <div class="feature-icon text-center mb-3">
                            <i class="fas fa-book fa-2x" style="color: #4e73df;"></i>
                        </div>
                        <h3 class="card-title"><?php echo htmlspecialchars($disciplina['nome']); ?></h3>
                        <p class="card-text"><?php echo htmlspecialchars($disciplina['descricao']); ?></p>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_type'] === 'aluno'): ?>
                            <a href="<?php echo BASE_URL; ?>/aluno/disciplinas/<?php echo $disciplina['id']; ?>" class="btn btn-primary mt-3">Saiba Mais</a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>/login" class="btn btn-primary mt-3">Faça Login para Ver Mais</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">Nenhuma disciplina disponível no momento.</p>
        <?php endif; ?>
    </div>
</section>