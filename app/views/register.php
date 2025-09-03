<?php
var_dump($_SESSION);
$title = 'Novo Usuário';
//session_start(); // Garantir que a sessão esteja ativa (embora já deva estar via bootstrap.php)
$userType = $_SESSION['user_type'] ?? 'visitante'; // Padrão para visitante se não logado
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <section class="container my-5">
        <h1 class="display-5 fw-bold mb-4"><?php echo $title; ?></h1>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="<?php echo BASE_URL; ?>/admin/usuarios">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" required>
            </div>
            <div class="mb-3">
                <label for="contacto" class="form-label">Contacto</label>
                <input type="text" class="form-control" id="contacto" name="contacto" required>
            </div>
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select class="form-select" id="tipo" name="tipo" required>
                    <?php
                    // Condições baseadas no tipo de usuário logado
                    if ($userType === 'admin') {
                        echo '<option value="admin">Admin</option>';
                        echo '<option value="gerente">Gerente</option>';
                    }
                    if ($userType === 'admin' || $userType === 'gerente') {
                        echo '<option value="professor">Professor</option>';
                        echo '<option value="aluno">Aluno</option>';
                    }
                    if ($userType === 'visitante') {
                        echo '<option value="aluno">Aluno</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="ativo">Ativo</option>
                    <option value="inativo">Inativo</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Criar</button>
        </form>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>