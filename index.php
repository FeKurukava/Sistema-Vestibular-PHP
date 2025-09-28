<?php
session_start();

$usuarios = [
    'joao' => '1234',
    'maria' => '4321'
];

if (isset($_SESSION['usuario'])) {
    header("Location: dados.php");
    exit;
}

$erro = '';

if (isset($_POST['login'])) {
    $login = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);

    if (isset($usuarios[$login]) && $usuarios[$login] === $senha) {
        
        $_SESSION['usuario'] = $login;
        
        if (!isset($_SESSION['dados'])) {
            $_SESSION['dados'] = [
                'pessoais' => [], 
                'endereco' => [], 
                'curso' => ''     
            ];
        }
        
        header("Location: dados.php");
        exit;
        
    } else {
        $erro = "Usuário ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Vestibular</title>
    <link rel="stylesheet" href="estilo.css"> 
</head>
<body>
    <div class="container"> <h2>Login</h2>
        <?php if($erro) echo "<p style='color:red;'>$erro</p>"; ?>
        
        <form method="POST">
            <label>Usuário:</label> <input type="text" name="usuario" required><br>
            <label>Senha:</label> <input type="password" name="senha" required><br>
            
            <div class="form-actions" style="justify-content: flex-end;"> 
                <button type="submit" name="login">Login</button>
            </div>
        </form>
        
    </div> 
</body>
</html>