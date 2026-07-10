<?php
require_once 'conexao.php';


if(isset($_POST['adicionar'])) {
    $nome = mysqli_real_escape_string($doar, $_POST['nome']);
    $descricao = mysqli_real_escape_string($doar, $_POST['descricao']);
    $meta = floatval($_POST['meta']);
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];
    $status = $_POST['status'];
    
    $sql = "INSERT INTO campanhas (nome, descricao, meta, data_inicio, data_fim, status) 
            VALUES ('$nome', '$descricao', $meta, '$data_inicio', '$data_fim', '$status')";
    
    if(mysqli_query($doar, $sql)) {
        $_SESSION['mensagem'] = "Campanha criada com sucesso!";
        $_SESSION['tipo'] = "success";
    } else {
        $_SESSION['mensagem'] = "Erro: " . mysqli_error($doar);
        $_SESSION['tipo'] = "error";
    }
    header("Location: campanhas.php");
    exit();
}


if(isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    mysqli_query($doar, "DELETE FROM campanhas WHERE id = $id");
    $_SESSION['mensagem'] = "Campanha removida!";
    $_SESSION['tipo'] = "success";
    header("Location: campanhas.php");
    exit();
}

$campanhas = mysqli_query($doar, "SELECT * FROM campanhas ORDER BY created_at DESC");

$mensagem = $_SESSION['mensagem'] ?? '';
$tipo = $_SESSION['tipo'] ?? '';
unset($_SESSION['mensagem'], $_SESSION['tipo']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campanhas - SISCAD</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>

<header class="header">
    <div class="logo">
        <h1><i class="fas fa-hand-holding-heart"></i> Engajamento de Doações</h1>
        <p>Sistema de Gestão de Doações</p>
    </div>
    <nav class="nav">
        <a href="index.php">Início</a>
        <a href="doadores.php">Doadores</a>
        <a href="doacoes.php">Doações</a>
        <a href="campanhas.php" class="active">Campanhas</a>
        <a href="comparativos.php">Relatórios</a>
    </nav>
</header>

<div class="container">
    <?php if($mensagem): ?>
        <div class="alert alert-<?php echo $tipo; ?>"><?php echo $mensagem; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-plus-circle"></i> Criar Nova Campanha</h2>
        </div>
        <div class="card-body">
            <form method="POST" class="form-grid">
                <div class="form-group full-width">
                    <label>Nome da Campanha *</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>
                <div class="form-group full-width">
                    <label>Descrição</label>
                    <textarea name="descricao" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Meta (R$) *</label>
                    <input type="number" step="0.01" name="meta" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Data Início *</label>
                    <input type="date" name="data_inicio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Data Fim *</label>
                    <input type="date" name="data_fim" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="ativa">Ativa</option>
                        <option value="planejada">Planejada</option>
                        <option value="encerrada">Encerrada</option>
                    </select>
                </div>
                <div class="form-actions full-width">
                    <button type="submit" name="adicionar" class="btn btn-primary">Criar Campanha</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-bullhorn"></i> Campanhas</h2>
        </div>
        <div class="card-body">
            <div class="campanhas-grid">
                <?php while($camp = mysqli_fetch_assoc($campanhas)): 
                    $percentual = $camp['meta'] > 0 ? ($camp['arrecadado'] / $camp['meta']) * 100 : 0;
                ?>
                <div class="campanha-card">
                    <div class="campanha-titulo"><?php echo htmlspecialchars($camp['nome']); ?></div>
                    <div class="campanha-status status-<?php echo $camp['status']; ?>"><?php echo ucfirst($camp['status']); ?></div>
                    <p class="campanha-desc"><?php echo htmlspecialchars($camp['descricao']); ?></p>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo min($percentual, 100); ?>%"></div>
                    </div>
                    <div class="campanha-valores">
                        <span>Meta: R$ <?php echo number_format($camp['meta'], 2, ',', '.'); ?></span>
                        <span>Arrecadado: R$ <?php echo number_format($camp['arrecadado'], 2, ',', '.'); ?></span>
                    </div>
                    <div class="campanha-datas">
                        <span><i class="fas fa-calendar"></i> Início: <?php echo date('d/m/Y', strtotime($camp['data_inicio'])); ?></span>
                        <span><i class="fas fa-calendar-check"></i> Fim: <?php echo date('d/m/Y', strtotime($camp['data_fim'])); ?></span>
                    </div>
                    <div class="campanha-acoes">
                        <a href="doacoes.php?campanha=<?php echo $camp['id']; ?>" class="btn-donate"><i class="fas fa-heart"></i> Doar</a>
                        <a href="?excluir=<?php echo $camp['id']; ?>" class="btn-delete-campanha" onclick="return confirm('Remover campanha?')"><i class="fas fa-trash"></i> Excluir</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>