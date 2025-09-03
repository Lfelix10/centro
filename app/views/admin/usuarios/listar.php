<?php $title = 'Lista de Usuários'; ?>
<section class="container my-5">
    <h1 class="display-5 fw-bold mb-4"><?php echo $title; ?></h1>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <a href="<?php echo BASE_URL; ?>/admin/usuarios/novo" class="btn btn-success mb-3">Novo Usuário</a>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Contacto</th>
                <th>Tipo</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?php echo $usuario['id']; ?></td>
                    <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['contacto']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['tipo']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['status']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>/admin/usuarios/<?php echo $usuario['id']; ?>/editar" class="btn btn-warning btn-sm">Editar</a>
                        <form action="<?php echo BASE_URL; ?>/admin/usuarios/<?php echo $usuario['id']; ?>/excluir" method="POST" style="display:inline;">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>