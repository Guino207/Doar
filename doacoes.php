<?php
require_once 'conexao.php';


if(isset($_POST['registrar'])) {
    $doador_id = intval($_POST['doador_id']);
    $campanha_id = !empty($_POST['campanha_id']) ? intval($_POST['campanha_id']) : 'NULL';
    $valor = floatval(str_replace(',', '.', str_replace('R$', '', $_POST['valor'])));
    $tipo = mysqli_real_escape_string($doar, $_POST['tipo']);
    $forma_pagamento = mysqli_real_escape_string($doar, $_POST['forma_pagamento']);
    $data_doacao = $_POST['data_doacao'];
    $observacao = mysqli_real_escape_string($doar, $_POST['observacao']);
    
    if($campanha_id == 'NULL') {
        $sql = "INSERT INTO doacoes (doador_id, campanha_id, valor, tipo, forma_pagamento, data_doacao, observacao) 
                VALUES ($doador_id, NULL, $valor, '$tipo', '$forma_pagamento', '$data_doacao', '$observacao')";
    } else {
        $sql = "INSERT INTO doacoes (doador_id, campanha_id, valor, tipo, forma_pagamento, data_doacao, observacao) 
                VALUES ($doador_id, $campanha_id, $valor, '$tipo', '$forma_pagamento', '$data_doacao', '$observacao')";

        mysqli_query($doar, "UPDATE campanhas SET arrecadado = arrecadado + $valor WHERE id = $campanha_id");
    }
    
    if(mysqli_query($doar, $sql)) {
        $_SESSION['mensagem'] = "Doação registrada com sucesso!";
        $_SESSION['tipo'] = "success";
    } else {
        $_SESSION['mensagem'] = "Erro: " . mysqli_error($doar);
        $_SESSION['tipo'] = "error";
    }
    header("Location: doacoes.php");
    exit();
}


$doadores = mysqli_query($doar, "SELECT id, nome FROM doadores ORDER BY nome");
$campanhas = mysqli_query($doar, "SELECT id, nome FROM campanhas WHERE status = 'ativa' ORDER BY nome");


$doacoes = mysqli_query($doar, "SELECT d.nome as doador, do.*, c.nome as campanha 
                                FROM doacoes do 
                                LEFT JOIN doadores d ON do.doador_id = d.id 
                                LEFT JOIN campanhas c ON do.campanha_id = c.id 
                                ORDER BY do.data_doacao DESC");

$mensagem = $_SESSION['mensagem'] ?? '';
$tipo = $_SESSION['tipo'] ?? '';
unset($_SESSION['mensagem'], $_SESSION['tipo']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doações - SISCAD</title>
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
        <a href="doacoes.php" class="active">Doações</a>
        <a href="campanhas.php">Campanhas</a>
        <a href="comparativos.php">Relatórios</a>
    </nav>
</header>

<div class="container">
    <?php if($mensagem): ?>
        <div class="alert alert-<?php echo $tipo; ?>"><?php echo $mensagem; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-hand-holding-heart"></i> Registrar Doação</h2>
        </div>
        <div class="card-body">
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Doador *</label>
                    <select name="doador_id" class="form-control" required>
                        <option value="">Selecione</option>
                        <?php while($row = mysqli_fetch_assoc($doadores)): ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['nome']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Campanha (opcional)</label>
                    <select name="campanha_id" class="form-control">
                        <option value="">Nenhuma campanha</option>
                        <?php while($row = mysqli_fetch_assoc($campanhas)): ?>
                            <option value="<?php echo $row['id']; ?>" <?php echo (isset($_GET['campanha']) && $_GET['campanha'] == $row['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($row['nome']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Valor *</label>
                    <input type="text" name="valor" class="form-control valor" required placeholder="R$ 0,00">
                </div>
                <div class="form-group">
                    <label>Tipo de Doação *</label>
                    <select name="tipo" class="form-control" required>
                        <option value="Dinheiro">Dinheiro</option>
                        <option value="Alimentos">Alimentos</option>
                        <option value="Roupas">Roupas</option>
                        <option value="Material Escolar">Material Escolar</option>
                        <option value="Equipamentos">Equipamentos</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Forma de Pagamento</label>
                    <select name="forma_pagamento" class="form-control">
                        <option value="PIX">PIX</option>
                        <option value="Cartão">Cartão</option>
                        <option value="Boleto">Boleto</option>
                        <option value="Dinheiro">Dinheiro</option>
                        <option value="Transferência">Transferência</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Data da Doação *</label>
                    <input type="date" name="data_doacao" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group full-width">
                    <label>Observação</label>
                    <textarea name="observacao" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-actions full-width">
                    <button type="submit" name="registrar" class="btn btn-primary">Registrar Doação</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-history"></i> Histórico de Doações</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Doador</th><th>Campanha</th><th>Valor</th><th>Tipo</th><th>Pagamento</th><th>Data</th></tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_geral = 0;
                        while($row = mysqli_fetch_assoc($doacoes)): 
                            $total_geral += $row['valor'];
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['doador']); ?></td>
                            <td><?php echo $row['campanha'] ?: 'Doação Geral'; ?></td>
                            <td>R$ <?php echo number_format($row['valor'], 2, ',', '.'); ?></td>
                            <td><?php echo $row['tipo']; ?></td>
                            <td><?php echo $row['forma_pagamento']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['data_doacao'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($total_geral > 0): ?>
                            <tr class="table-total">
                                <td colspan="2"><strong>Total Geral</strong></td>
                                <td colspan="4"><strong>R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></strong></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>