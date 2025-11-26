<?php
session_start();
require 'conexao.php';

if (isset($_POST['entrar'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        header("Location: painel.php");
        exit;
    } else {
        $erro = "Dados incorretos!";
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<div class="login-ajuste">
    <div class="cartoes caixa-login">
        <h2 style="text-align: center;">Login</h2>
        
        <?php if(isset($erro)) echo "<p style='color:red; text-align:center'>$erro</p>"; ?>
        
        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>
            
            <label>Senha</label>
            <input type="password" name="senha" required>
            
            <button type="submit" name="entrar" class="botoes primeiro-botao largura-100">Entrar</button>
        </form>
        
        <p style="text-align: center; margin-top: 15px;">
            <a href="cadastro.php">Criar conta</a>
        </p>
    </div>
</div>

</body>
</html>