<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}


if (!isset($_SESSION['dados']['endereco'])) {
    $_SESSION['dados']['endereco'] = [];
}

if (empty($_SESSION['dados']['pessoais'])) {
    header("Location: dados.php");
    exit;
}

$erro = '';

if (isset($_POST['proximo'])) {
    if (empty($_POST['rua']) || empty($_POST['cidade'])) {
        $erro = "Por favor, preencha todos os campos obrigatórios.";
    } else {
        $_SESSION['dados']['endereco'] = [
            'rua' => trim($_POST['rua']),
            'cidade' => trim($_POST['cidade'])
        ];
        
        header("Location: curso.php");
        exit;
    }
}

$rua = $_SESSION['dados']['endereco']['rua'] ?? '';
$cidade = $_SESSION['dados']['endereco']['cidade'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Etapa 2: Endereço</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">

        <h2>Etapa 2 de 3: Endereço</h2>
        <?php if($erro) echo "<p style='color:red;'>$erro</p>"; ?>
        
        <form method="POST">
            <label>Rua:</label> <input type="text" name="rua" value="<?php echo htmlspecialchars($rua); ?>" required><br>
            <label>Cidade:</label> <input type="text" name="cidade" value="<?php echo htmlspecialchars($cidade); ?>" required><br>
            
            <div class="form-actions">
                <a href="dados.php">Voltar</a>
                <button type="submit" name="proximo">Próxima Etapa</button>
            </div>
        </form>
        <p style="text-align: center; margin-top: 15px;"><a href="logout.php">Sair</a></p>
        
    </div>
</body>
</html>