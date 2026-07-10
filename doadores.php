<?php
require_once 'conexao.php';

// Adicionar doador
if(isset($_POST['adicionar'])) {
    $nome = mysqli_real_escape_string($doar, $_POST['nome']);
    $email = mysqli_real_escape_string($doar, $_POST['email']);
    $telefone = mysqli_real_escape_string($doar, $_POST['telefone']);
    $endereco = mysqli_real_escape_string($doar, $_POST['endereco']);
    $data_cadastro = date('Y-m-d');
    
    $sql = "INSERT INTO doadores (nome, email, telefone, endereco, data_cadastro) 
            VALUES ('$nome', '$email', '$telefone', '$endereco', '$data_cadastro')";
    
    if(mysqli_query($doar, $sql)) {
        $_SESSION['mensagem'] = "Doador cadastrado com sucesso!";
        $_SESSION['tipo'] = "success";
    } else {
        $_SESSION['mensagem'] = "Erro: " . mysqli_error($doar);
        $_SESSION['tipo'] = "error";
    }
    header("Location: doadores.php");
    exit();
}


$editando = null;
if(isset($_GET['editar'])) {
    $id = intval($_GET['editar']);
    $result = mysqli_query($doar, "SELECT * FROM doadores WHERE id = $id");
    $editando = mysqli_fetch_assoc($result);
}


if(isset($_POST['atualizar'])) {
    $id = intval($_POST['id']);
    $nome = mysqli_real_escape_string($doar, $_POST['nome']);
    $email = mysqli_real_escape_string($doar, $_POST['email']);
    $telefone = mysqli_real_escape_string($doar, $_POST['telefone']);
    $endereco = mysqli_real_escape_string($doar, $_POST['endereco']);
    
    $sql = "UPDATE doadores SET nome='$nome', email='$email', telefone='$telefone', endereco='$endereco' WHERE id=$id";
    
    if(mysqli_query($doar, $sql)) {
        $_SESSION['mensagem'] = "Doador atualizado com sucesso!";
        $_SESSION['tipo'] = "success";
    } else {
        $_SESSION['mensagem'] = "Erro: " . mysqli_error($doar);
        $_SESSION['tipo'] = "error";
    }
    header("Location: doadores.php");
    exit();
}


if(isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    mysqli_query($doar, "DELETE FROM doadores WHERE id = $id");
    $_SESSION['mensagem'] = "Doador removido com sucesso!";
    $_SESSION['tipo'] = "success";
    header("Location: doadores.php");
    exit();
}


$doadores = mysqli_query($doar, "SELECT * FROM doadores ORDER BY data_cadastro DESC");

$mensagem = $_SESSION['mensagem'] ?? '';
$tipo = $_SESSION['tipo'] ?? '';
unset($_SESSION['mensagem'], $_SESSION['tipo']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doadores - SISCAD Doações</title>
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
        <a href="doadores.php" class="active">Doadores</a>
        <a href="doacoes.php">Doações</a>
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
            <h2><i class="fas <?php echo $editando ? 'fa-edit' : 'fa-user-plus'; ?>"></i> 
                <?php echo $editando ? 'Editar Doador' : 'Cadastrar Doador'; ?>
            </h2>
        </div>
        <div class="card-body">
            <form method="POST" class="form-grid">
                <?php if($editando): ?>
                    <input type="hidden" name="id" value="<?php echo $editando['id']; ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Nome Completo *</label>
                    <input type="text" name="nome" required class="form-control" value="<?php echo $editando ? htmlspecialchars($editando['nome']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $editando ? $editando['email'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Telefone</label>
                    <input type="text" name="telefone" class="form-control telefone" value="<?php echo $editando ? $editando['telefone'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Endereço</label>
                    <input type="text" name="endereco" class="form-control" value="<?php echo $editando ? htmlspecialchars($editando['endereco']) : ''; ?>">
                </div>
                <div class="form-actions">
                    <?php if($editando): ?>
                        <button type="submit" name="atualizar" class="btn btn-primary">Atualizar</button>
                        <a href="doadores.php" class="btn btn-warning">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="adicionar" class="btn btn-primary">Cadastrar Doador</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-users"></i> Lista de Doadores</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Data Cadastro</th><th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($doadores)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nome']); ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['telefone']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['data_cadastro'])); ?></td>
                            <td> class="action-buttons">
                                <a href="?editar=<?php echo $row['id']; ?>" class="btn-icon btn-edit"><i class="fas fa-edit"></i></a>
                                <a href="?excluir=<?php echo $row['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Remover este doador?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>