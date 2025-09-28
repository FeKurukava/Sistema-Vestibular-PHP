<?php
session_start();

// 1. Proteção de Login
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

// Garante que a estrutura de dados 'pessoais' exista
if (!isset($_SESSION['dados']['pessoais'])) {
    $_SESSION['dados']['pessoais'] = [];
}

/* // 2. BLOCO REMOVIDO: Este era o código que impedia o botão "Voltar" de funcionar.
// if (isset($_POST['proximo']) === false && !empty($_SESSION['dados']['pessoais'])) {
//     header("Location: endereco.php");
//     exit;
// }
// Ao remover, se o usuário voltar, ele permanece aqui e pode editar.
*/

$erro = '';

if (isset($_POST['proximo'])) {
    if (empty($_POST['nome']) || empty($_POST['cpf'])) {
        $erro = "Por favor, preencha todos os campos obrigatórios.";
    } else {
        // Salva os dados na sessão
        $_SESSION['dados']['pessoais'] = [
            'nome' => trim($_POST['nome']),
            'cpf' => trim($_POST['cpf'])
        ];
        
        // 3. Redireciona para a próxima etapa APENAS APÓS O SUBMIT
        header("Location: endereco.php");
        exit;
    }
}

// Inicialização segura de variáveis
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