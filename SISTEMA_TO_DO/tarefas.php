<?php
require 'conexao.php';
require 'includes/menu.php';
require 'includes/cabecalho.php';

if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }

$usuario_id = $_SESSION['usuario_id'];
$busca = $_GET['busca'] ?? '';
$status = $_GET['status'] ?? 'todos';

$sql = "SELECT * FROM tarefas WHERE usuario_id = ?";
$params = [$usuario_id];

if ($busca) {
    $sql .= " AND (titulo LIKE ? OR descricao LIKE ?)";
    $params[] = "%$busca%";
    $params[] = "%$busca%";
}
if ($status == 'pendentes') $sql .= " AND concluida = 0";
elseif ($status == 'concluidas') $sql .= " AND concluida = 1";

$sql .= " ORDER BY data_criacao DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="bloco">
    <h2>Minhas Tarefas</h2>

    <div class="cartoes">
        <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="busca" placeholder="Buscar..." value="<?php echo htmlspecialchars($busca); ?>" style="flex: 1;">
            <select name="status" style="flex: 0 0 150px;">
                <option value="todos" <?php echo $status=='todos'?'selected':''; ?>>Todos</option>
                <option value="pendentes" <?php echo $status=='pendentes'?'selected':''; ?>>Pendentes</option>
                <option value="concluidas" <?php echo $status=='concluidas'?'selected':''; ?>>Concluídas</option>
            </select>
            <button type="submit" class="botoes primeiro-botao">Filtrar</button>
        </form>
    </div>

    <div class="grade-tarefas">
        <?php if(count($tarefas) > 0): ?>
            <?php foreach($tarefas as $t): ?>
                
                <div class="cartoes" style="border-left: 5px solid <?php echo $t['concluida'] ? '#28a745' : '#ffc107'; ?>">

                    <div class="ajuste-tela">
                        <h4 style="margin-top: 0; width: 70%;">
                            <?php echo htmlspecialchars($t['titulo']); ?>
                        </h4>
                        <?php if($t['concluida']): ?>
                            <span class="etiquetas etiquetas-concluida">Concluída</span>
                        <?php else: ?>
                            <span class="etiquetas etiquetas-pendente">Pendente</span>
                        <?php endif; ?>
                    </div>

                    <p style="color: #666; margin: 10px 0; white-space: pre-wrap;"><?php echo htmlspecialchars($t['descricao']); ?></p>

                    <div class="ajuste-tela" style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px;">
                        <small>📅 <?php echo date('d/m/Y', strtotime($t['data_criacao'])); ?></small>
                        <div class="ajuste-acoes">
                            <a href="editar_tarefa.php?id=<?php echo $t['id']; ?>" class="botoes botao-aviso botao-pequeno">Editar</a>
                            <a href="acoes.php?acao=excluir&id=<?php echo $t['id']; ?>" class="botoes botao-erro botao-pequeno" onclick="return confirm('Excluir?')">Excluir</a>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma tarefa encontrada.</p>
        <?php endif; ?>
    </div>
</div>

<?php require 'includes/rodape.php'; ?>