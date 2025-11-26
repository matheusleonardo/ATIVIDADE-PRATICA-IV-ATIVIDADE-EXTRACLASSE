<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: painel.php");
    exit;
}

$id_tarefa = $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];
$erro = "";

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id_tarefa, $usuario_id]);
$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    echo "Tarefa não encontrada!";
    exit;
}

if (isset($_POST['atualizar'])) {
    $titulo = strip_tags($_POST['titulo']);
    $descricao = strip_tags($_POST['descricao']);

    if (empty($titulo)) {
        $erro = "O título não pode ficar vazio.";
    } else {
        $sql = "UPDATE tarefas SET titulo = ?, descricao = ? WHERE id = ? AND usuario_id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$titulo, $descricao, $id_tarefa, $usuario_id])) {
            header("Location: painel.php");
            exit;
        } else {
            $erro = "Erro ao atualizar a tarefa.";
        }
    }
}

require 'includes/cabecalho.php';
require 'includes/menu.php';
?>

<div class="bloco">
    <div class="cartoes" style="max-width: 600px; margin: 0 auto;">
        <h3>Editar Tarefa</h3>

        <?php if(!empty($erro)): ?>
            <p style="color: red; background: #ffeeee; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
                <?php echo $erro; ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <label>Título</label>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required>

            <label>Descrição</label>
            <textarea name="descricao" rows="5"><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>

            <div style="text-align: right; margin-top: 15px;">
                <a href="painel.php" class="botoes botao-menor">Cancelar</a>
                <button type="submit" name="atualizar" class="botoes botao-sucesso">Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>

<?php require 'includes/rodape.php'; ?>