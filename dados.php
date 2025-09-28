<?php
session_start();


if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}


if (!isset($_SESSION['dados']['pessoais'])) {
    $_SESSION['dados']['pessoais'] = [];
}

$erro = '';

if (isset($_POST['proximo'])) {
    if (empty($_POST['nome']) || empty($_POST['cpf'])) {
        $erro = "Por favor, preencha todos os campos obrigatórios.";
    } else {
 
        $_SESSION['dados']['pessoais'] = [
            'nome' => trim($_POST['nome']),
            'cpf' => trim($_POST['cpf'])
        ];
        
  
        header("Location: endereco.php");
        exit;
    }
}


$nome = $_SESSION['dados']['pessoais']['nome'] ?? '';
$cpf = $_SESSION['dados']['pessoais']['cpf'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Etapa 1: Dados Pessoais</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">

        <h2>Etapa 1 de 3: Dados Pessoais</h2>
        <?php if($erro) echo "<p style='color:red;'>$erro</p>"; ?>
        
        <form method="POST">
            <label>Nome:</label> <input type="text" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required><br>
            <label>CPF:</label> <input type="text" name="cpf" value="<?php echo htmlspecialchars($cpf); ?>" required><br>
            
            <div class="form-actions">
                <a href="logout.php">Sair</a>
                <button type="submit" name="proximo">Próxima Etapa</button>
            </div>
        </form>
        
    </div>
</body>
</html>