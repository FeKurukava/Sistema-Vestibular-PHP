<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

if (empty($_SESSION['dados']['endereco'])) {
    header("Location: endereco.php");
    exit;
}

$cursos_disponiveis = ['Engenharia', 'Medicina', 'Direito'];
$erro = '';
$mensagem = '';
$curso_selecionado = $_SESSION['dados']['curso'] ?? '';

if (isset($_POST['finalizar'])) {
    if (empty($_POST['curso'])) {
        $erro = "Por favor, selecione um curso.";
    } else {
        $_SESSION['dados']['curso'] = trim($_POST['curso']);
        $curso_selecionado = $_POST['curso']; 
        $mensagem = "Inscrição finalizada! Curso escolhido salvo com sucesso: " . htmlspecialchars($curso_selecionado);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Escolha do Curso</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">

        <h2>Escolha do Curso</h2>
        <?php 
        if($mensagem) echo "<p style='color:green;'>$mensagem</p>";
        if($erro) echo "<p style='color:red;'>$erro</p>"; 
        ?>

        <p>Seu curso atual: <strong><?php echo htmlspecialchars($curso_selecionado)?></strong></p>

        <form method="POST">
            <?php foreach ($cursos_disponiveis as $curso): ?>
                <label style="display: block; margin-bottom: 5px;">
                    <input type="radio" name="curso" value="<?php echo $curso; ?>" 
                           <?php if ($curso_selecionado == $curso) echo 'checked'; ?>> 
                    <?php echo $curso; ?>
                </label>
            <?php endforeach; ?>
            
            <div class="form-actions" style="margin-top: 20px;">
                <a href="endereco.php">Voltar</a>
                <button type="submit" name="finalizar">Salvar e Finalizar</button>
            </div>
        </form>
        <p style="text-align: center; margin-top: 15px;"><a href="logout.php">Sair</a></p>
        
    </div>
</body>
</html>