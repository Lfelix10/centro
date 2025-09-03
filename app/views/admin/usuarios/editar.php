<?php $title = 'Editar Usuário'; ?>
<section class="container my-5">
    <h1 class="display-5 fw-bold mb-4"><?php echo $title; ?></h1>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="<?php echo BASE_URL; ?>/admin/usuarios/<?php echo $usuario['id']; ?>">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="senha" class="form-label">Senha (deixe em branco para não alterar)</label>
            <input type="password" class="form-control" id="senha" name="senha">
        </div>
        <div class="mb-3">
            <label for="contacto" class="form-label">Contacto</label>
            <input type="text" class="form-control" id="contacto" name="contacto" value="<?php echo htmlspecialchars($usuario['contacto']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select class="form-select" id="tipo" name="tipo" required>
                <option value="admin" <?php echo $usuario['tipo'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="gerente" <?php echo $usuario['tipo'] === 'gerente' ? 'selected' : ''; ?>>Gerente</option>
                <option value="professor" <?php echo $usuario['tipo'] === 'professor' ? 'selected' : ''; ?>>Professor</option>
                <option value="aluno" <?php echo $usuario['tipo'] === 'aluno' ? 'selected' : ''; ?>>Aluno</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
                <option value="ativo" <?php echo $usuario['status'] === 'ativo' ? 'selected' : ''; ?>>Ativo</option>
                <option value="inativo" <?php echo $usuario['status'] === 'inativo' ? 'selected' : ''; ?>>Inativo</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
</section>