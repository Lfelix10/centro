<?php $title = 'Contato'; ?>
<section class="container my-5">
    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <h1 class="display-5 fw-bold mb-4">Entre em Contato Conosco</h1>
            <p class="lead mb-5">Estamos aqui para ajudar! Entre em contato para mais informações ou para agendar uma consulta.</p>

            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="card p-4 h-100">
                        <div class="feature-icon text-center mb-3">
                            <i class="fas fa-phone fa-2x" style="color: #4e73df;"></i>
                        </div>
                        <h4>Telefone</h4>
                        <p class="mb-0">(+258) 842167684</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 h-100">
                        <div class="feature-icon text-center mb-3">
                            <i class="fas fa-envelope fa-2x" style="color: #4e73df;"></i>
                        </div>
                        <h4>Email</h4>
                        <p class="mb-0">levyfelix9@gmail.com</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 h-100">
                        <div class="feature-icon text-center mb-3">
                            <i class="fas fa-map-marker-alt fa-2x" style="color: #4e73df;"></i>
                        </div>
                        <h4>Localização</h4>
                        <p class="mb-0">Maputo, Moçambique (Endereço a ser definido)</p>
                    </div>
                </div>
            </div>

            <div class="card p-4 shadow-sm">
                <h4 class="mb-4">Envie-nos uma Mensagem</h4>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <form method="POST" action="<?php echo BASE_URL; ?>contato">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="mensagem" class="form-label">Mensagem</label>
                        <textarea class="form-control" id="mensagem" name="mensagem" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </form>
            </div>
        </div>
    </div>
</section>