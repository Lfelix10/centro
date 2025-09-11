<?php $title = 'Home'; ?>
<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Centro de Conhecimento Bom Aproveitamento - CCBA</h1>
        <p class="lead mb-5">Ajudamos você a alcançar seus objetivos acadêmicos com aulas personalizadas e material didático exclusivo</p>
        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
            <a href="<?php echo BASE_URL; ?>/register" class="btn btn-primary btn-lg px-4 gap-3">
                <i class="fas fa-user-plus me-1"></i> Cadastre-se
            </a>
            <a href="<?php echo BASE_URL; ?>/disciplinas" class="btn btn-light btn-lg px-4">
                <i class="fas fa-book-open me-1"></i> Nossas Disciplinas
            </a>
        </div>

        <!-- Elementos flutuantes surrealistas -->
        <div style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; pointer-events: none;">
            <?php for ($i = 0; $i < 10; $i++): ?>
                <div style="position: absolute; background: rgba(255, 255, 255, 0.1); border-radius: 50%; animation: float <?php echo rand(10, 20); ?>s infinite ease-in-out; top: <?php echo rand(0, 80); ?>%; left: <?php echo rand(0, 90); ?>%; width: <?php echo rand(20, 100); ?>px; height: <?php echo rand(20, 100); ?>px;"></div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="container my-5">
    <div class="row text-center">
        <div class="col-md-4">
            <div class="feature-card card h-100 p-4" style="border: 2px solid #ffc107;">
                <div class="feature-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3>Professores Qualificados</h3>
                <p>Nossa equipe é composta por professores experientes e especializados em suas áreas de atuação.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card card h-100 p-4" style="border: 2px solid #ffc107;">
                <div class="feature-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3>Material Didático</h3>
                <p>Acesso a materiais exclusivos e atualizados para todas as disciplinas oferecidas.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card card h-100 p-4" style="border: 2px solid #ffc107;">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Monitoramento de Progresso</h3>
                <p>Acompanhamento individualizado do desempenho e evolução de cada aluno.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="bg-light py-5">
    <div class="container text-center " style="border: 2px solid #ffc107;">
        <h2 class="mb-4">Pronto para dar o próximo passo?</h2>
        <p class="lead mb-4">Entre em contato conosco e descubra como podemos ajudar você a alcançar seus objetivos.</p>
        <a href="<?php echo BASE_URL; ?>/contato" class="btn btn-primary btn-lg">
            <i class="fas fa-envelope me-1"></i> Fale Conosco
        </a>
    </div>
</section>