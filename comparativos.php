<?php
require_once 'conexao.php';


$por_mes = mysqli_query($doar, "SELECT DATE_FORMAT(data_doacao, '%Y-%m') as mes, 
                                 SUM(valor) as total, COUNT(*) as qtd 
                                 FROM doacoes 
                                 GROUP BY mes 
                                 ORDER BY mes DESC 
                                 LIMIT 12");

$top_doadores = mysqli_query($doar, "SELECT d.nome, SUM(do.valor) as total, COUNT(do.id) as qtd
                                      FROM doacoes do
                                      JOIN doadores d ON do.doador_id = d.id
                                      GROUP BY d.id
                                      ORDER BY total DESC
                                      LIMIT 10");


$por_tipo = mysqli_query($doar, "SELECT tipo, COUNT(*) as qtd, SUM(valor) as total
                                  FROM doacoes
                                  GROUP BY tipo
                                  ORDER BY total DESC");


$campanhas = mysqli_query($doar, "SELECT nome, meta, arrecadado, 
                                   (arrecadado / meta * 100) as percentual
                                   FROM campanhas
                                   WHERE meta > 0
                                   ORDER BY percentual DESC");

$total_geral = mysqli_fetch_assoc(mysqli_query($doar, "SELECT SUM(valor) as total FROM doacoes"))['total'] ?? 0;
$total_doadores = mysqli_fetch_assoc(mysqli_query($doar, "SELECT COUNT(DISTINCT doador_id) as total FROM doacoes"))['total'] ?? 0;
$media_doacao = $total_doadores > 0 ? $total_geral / $total_doadores : 0;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - SISCAD</title>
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
        <a href="campanhas.php">Campanhas</a>
        <a href="comparativos.php" class="active">Relatórios</a>
    </nav>
</header>

<div class="container">



    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-line"></i> Doações por Mês</h2>
            <button onclick="window.print()" class="btn-print"><i class="fas fa-print"></i> Imprimir</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Mês/Ano</th><th>Total Arrecadado</th><th>Número de Doações</th><th>Ticket Médio</th></tr></thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($por_mes)): ?>
                        <tr>
                            <td><?php echo date('F/Y', strtotime($row['mes'] . '-01')); ?></td>
                            <td>R$ <?php echo number_format($row['total'], 2, ',', '.'); ?></td>
                            <td><?php echo $row['qtd']; ?> doações</                            <td>R$ <?php echo number_format($row['total'] / $row['qtd'], 2, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
   
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-trophy"></i> Top 10 Doadores</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Posição</th><th>Doador</th><th>Total Doado</th><th>Número de Doações</th></tr></thead>
                    <tbody>
                        <?php 
                        $posicao = 1;
                        while($row = mysqli_fetch_assoc($top_doadores)): 
                        ?>
                        <tr>
                            <td><strong>#<?php echo $posicao; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td>R$ <?php echo number_format($row['total'], 2, ',', '.'); ?></td>
                            <td><?php echo $row['qtd']; ?> doações</td>
                        </tr>
                        <?php 
                        $posicao++;
                        endwhile; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-pie"></i> Doações por Tipo</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Tipo de Doação</th><th>Quantidade</th><th>Valor Total</th><th>Percentual</th></tr></thead>
                    <tbody>
                        <?php 
                        $total_geral_tipos = array_sum(array_column(mysqli_fetch_all($por_tipo, MYSQLI_ASSOC), 'total'));
                        mysqli_data_seek($por_tipo, 0);
                        while($row = mysqli_fetch_assoc($por_tipo)): 
                            $percentual = $total_geral_tipos > 0 ? ($row['total'] / $total_geral_tipos) * 100 : 0;
                        ?>
                        <tr>
                            <td><?php echo $row['tipo']; ?></td>
                            <td><?php echo $row['qtd']; ?> vezes</td>
                            <td>R$ <?php echo number_format($row['total'], 2, ',', '.'); ?></td>
                            <td><?php echo number_format($percentual, 1); ?>%</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-bar"></i> Performance das Campanhas</h2>
        </div>
        <div class="card-body">
            <?php while($camp = mysqli_fetch_assoc($campanhas)): ?>
            <div class="campanha-comparativo">
                <div class="campanha-nome"><?php echo htmlspecialchars($camp['nome']); ?></div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo min($camp['percentual'], 100); ?>%"></div>
                </div>
                <div class="campanha-stats">
                    <span>Meta: R$ <?php echo number_format($camp['meta'], 2, ',', '.'); ?></span>
                    <span>Arrecadado: R$ <?php echo number_format($camp['arrecadado'], 2, ',', '.'); ?></span>
                    <span>Percentual: <?php echo number_format($camp['percentual'], 1); ?>%</span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-file-alt"></i> Resumo Executivo</h2>
        </div>
        <div class="card-body">
            <?php
            $hoje = date('Y-m-d');
            $doacoes_hoje = mysqli_fetch_assoc(mysqli_query($doar, "SELECT SUM(valor) as total, COUNT(*) as qtd FROM doacoes WHERE data_doacao = '$hoje'"));
            $doacoes_mes = mysqli_fetch_assoc(mysqli_query($doar, "SELECT SUM(valor) as total, COUNT(*) as qtd FROM doacoes WHERE MONTH(data_doacao) = MONTH(CURDATE()) AND YEAR(data_doacao) = YEAR(CURDATE())"));
            $campanhas_ativas = mysqli_fetch_assoc(mysqli_query($doar, "SELECT COUNT(*) as total FROM campanhas WHERE status = 'ativa'"))['total'];
            ?>
            
            <div class="resumo-grid">
                <div class="resumo-item">
                    <div class="resumo-valor">R$ <?php echo number_format($doacoes_hoje['total'] ?? 0, 2, ',', '.'); ?></div>
                    <div class="resumo-label">Doações Hoje (<?php echo $doacoes_hoje['qtd'] ?? 0; ?> doações)</div>
                </div>
                <div class="resumo-item">
                    <div class="resumo-valor">R$ <?php echo number_format($doacoes_mes['total'] ?? 0, 2, ',', '.'); ?></div>
                    <div class="resumo-label">Doações no Mês (<?php echo $doacoes_mes['qtd'] ?? 0; ?> doações)</div>
                </div>
                <div class="resumo-item">
                    <div class="resumo-valor"><?php echo $campanhas_ativas; ?></div>
                    <div class="resumo-label">Campanhas Ativas</div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <p><i class="fas fa-hand-holding-heart"></i> Engajamento de doacoes - Sistema de Gestão de Doações</p>
    <p>Relatório gerado em <?php echo date('d/m/Y H:i:s'); ?></p>
</footer>

<script src="script.js"></script>
</body>
</html>