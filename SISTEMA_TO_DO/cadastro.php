<?php
require 'conexao.php';

$erro = "";

if (isset($_POST['cadastrar'])) {

    $nome = strip_tags(trim($_POST['nome']));
    
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    
    $senha = $_POST['senha'];

    if (strlen($senha) < 5 || !preg_match('/[A-Z]/', $senha) || !preg_match('/[0-9]/', $senha)) {
        $erro = "A senha deve ter no mínimo 5 caracteres, 1 letra maiúscula e 1 número.";
    } 
    elseif (empty($nome) || empty($email)) {
        $erro = "Preencha todos os campos!";
    } 
    else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $erro = "Este email já está cadastrado.";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([$nome, $email, $senhaHash])) {
                header("Location: index.php");
                exit;
            } else {
                $erro = "Erro ao cadastrar usuário.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Lista de Tarefas</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="login-ajuste">
        <div class="cartoes caixa-login">
            <h2 style="text-align: center; margin-bottom: 20px;">Crie sua Conta</h2>
            
            <?php if(!empty($erro)): ?>
                <div style="background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 0.9em;">
                    <?php echo $erro; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <label>Nome Completo</label>
                <input type="text" name="nome" placeholder="Seu nome" value="<?php echo isset($nome) ? $nome : ''; ?>" required>

                <label>Email</label>
                <input type="email" name="email" placeholder="seu@email.com" value="<?php echo isset($email) ? $email : ''; ?>" required>

                <label>Senha</label>
                <input type="password" name="senha" placeholder="Min 5 Caract, 1 Maiúscula, 1 Número" required>

                <button type="submit" name="cadastrar" class="botoes botao-sucesso largura-100" style="margin-top: 10px;">
                    Cadastrar
                </button>
            </form>

            <a href="index.php" class="link-voltar">&larr; Voltar para o Login</a>
        </div>
    </div>
</body>
</html>