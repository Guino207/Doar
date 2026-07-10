<?php require_once 'conexao.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISCAD - Sistema de Doações</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <!-- Don't forget to add new rote for style -->
</head>
<body>

<?php

$total_doadores = mysqli_fetch_assoc(mysqli_query($doar, "SELECT COUNT(*) as total FROM doadores"))['total'];
$total_doacoes = mysqli_fetch_assoc(mysqli_query($doar, "SELECT SUM(valor) as total FROM doacoes"))['total'] ?? 0;
$total_campanhas = mysqli_fetch_assoc(mysqli_query($doar, "SELECT COUNT(*) as total FROM campanhas WHERE status = 'ativa'"))['total'];


$campanhas = mysqli_query($doar, "SELECT * FROM campanhas WHERE status = 'ativa' ORDER BY data_fim ASC LIMIT 3");
?>


<header class="header">
    <div class="logo">
        <h1><i class="fas fa-hand-holding-heart"></i> Engajamento de Doações</h1>
        <p>Sistema de Gestão de Doações</p>
    </div>
    <nav class="nav">
        <a href="index.php" class="active">Início</a>
        <a href="doadores.php">Doadores</a>
        <a href="doacoes.php">Doações</a>
        <a href="campanhas.php">Campanhas</a>
        <a href="comparativos.php">Relatórios</a>
    </nav>
</header>


<section class="hero">
    <h1>Transforme vidas com <br>um gesto de amor</h1>
    <p>Sua doação faz a diferença. Junte-se a nós nessa corrente do bem e ajude quem mais precisa.</p>
    <div class="hero-buttons">
        <a href="doacoes.php" class="btn-primary"><i class="fas fa-heart"></i> Quero Doar</a>
        <a href="campanhas.php" class="btn-outline"><i class="fas fa-chart-line"></i> Ver Campanhas</a>
    </div>
</section>


<section class="stats">
    <div class="stat-card">
        <div class="stat-number"><?php echo $total_doadores; ?></div>
        <div class="stat-label">Doadores Cadastrados</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">R$ <?php echo number_format($total_doacoes, 2, ',', '.'); ?></div>
        <div class="stat-label">Total Arrecadado</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $total_campanhas; ?></div>
        <div class="stat-label">Campanhas Ativas</div>
    </div>
</section>

<?php if(mysqli_num_rows($campanhas) > 0): ?>
<section class="campanhas-destaque">
    <h2 class="section-title">Campanhas em Destaque</h2>
    <div class="campanhas-grid">
        <?php while($camp = mysqli_fetch_assoc($campanhas)): 
            $percentual = $camp['meta'] > 0 ? ($camp['arrecadado'] / $camp['meta']) * 100 : 0;
        ?>
        <div class="campanha-card">
            <div class="campanha-titulo"><?php echo htmlspecialchars($camp['nome']); ?></div>
            <p class="campanha-desc"><?php echo htmlspecialchars($camp['descricao']); ?></p>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo min($percentual, 100); ?>%"></div>
            </div>
            <div class="campanha-valores">
                <span>Meta: R$ <?php echo number_format($camp['meta'], 2, ',', '.'); ?></span>
                <span>Arrecadado: R$ <?php echo number_format($camp['arrecadado'], 2, ',', '.'); ?></span>
            </div>
            <a href="doacoes.php?campanha=<?php echo $camp['id']; ?>" class="campanha-link">
                Quero apoiar <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>


<section class="features">
    <h2 class="section-title">O que você pode fazer?</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-user-plus"></i></div>
            <h3>Registrar Doadores</h3>
            <p>Cadastre pessoas e organizações que desejam contribuir com sua causa.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-hand-holding-heart"></i></div>
            <h3>Registrar Doações</h3>
            <p>Registre doações em dinheiro, alimentos, roupas e muito mais.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-history"></i></div>
            <h3>Consultar Histórico</h3>
            <p>Acompanhe todo o histórico de doações e veja o impacto gerado.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-bullhorn"></i></div>
            <h3>Gerir Campanhas</h3>
            <p>Crie e gerencie campanhas específicas para diferentes causas.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
            <h3>Emitir Comparativos</h3>
            <p>Gere relatórios e compare resultados entre períodos e campanhas.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-file-alt"></i></div>
            <h3>Relatórios Completos</h3>
            <p>Exporte dados e tenha uma visão completa da sua organização.</p>
        </div>
    </div>
</section>

<footer class="footer">
    <p><i class="fas fa-hand-holding-heart"></i> Engajamento - Sistema de Gestão de Doações</p>
    <p>&copy; <?php echo date('Y'); ?> - Todos os direitos reservados</p>
</footer>

</body>
</html>