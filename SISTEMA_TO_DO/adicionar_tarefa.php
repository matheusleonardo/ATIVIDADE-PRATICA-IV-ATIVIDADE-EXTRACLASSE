<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$erro = "";

if (isset($_POST['salvar'])) {
    $titulo = strip_tags($_POST['titulo']);
    $descricao = strip_tags($_POST['descricao']);
    $usuario_id = $_SESSION['usuario_id'];

    if (empty($titulo)) {
        $erro = "O título é obrigatório.";
    } else {
        $sql = "INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$usuario_id, $titulo, $descricao])) {
            header("Location: painel.php");
            exit;
        } else {
            $erro = "Erro ao salvar no banco.";
        }
    }
}

require 'includes/cabecalho.php';
require 'includes/menu.php';
?>

<div class="bloco">
    <div class="cartoes" style="max-width: 600px; margin: 0 auto;">
        <h3 style="margin-bottom: 20px;">Nova Tarefa</h3>
        
        <?php if(!empty($erro)): ?>
            <p style="color: red; background: #ffeeee; padding: 10px; border-radius: 4px;">
                <?php echo $erro; ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <label>Título da Tarefa</label>
            <input type="text" name="titulo" placeholder="Ex: Aula de Laura" required>
            
            <label>Descrição (Opcional)</label>
            <textarea name="descricao" rows="5" placeholder="Detalhes..."></textarea>
            
            <div style="text-align: right; margin-top: 15px;">
                <a href="painel.php" class="botoes botao-menor">Cancelar</a>
                <button type="submit" name="salvar" class="botoes botao-sucesso">Salvar</button>
            </div>
        </form>
    </div>
</div>

<?php require 'includes/rodape.php'; ?>