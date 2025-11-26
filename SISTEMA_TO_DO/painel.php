<?php
require 'conexao.php';
require 'includes/menu.php'; 
require 'includes/cabecalho.php';


if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$id_usuario = $_SESSION['usuario_id'];


$pend = $pdo->query("SELECT COUNT(*) FROM tarefas WHERE usuario_id=$id_usuario AND concluida=0")->fetchColumn();
$conc = $pdo->query("SELECT COUNT(*) FROM tarefas WHERE usuario_id=$id_usuario AND concluida=1")->fetchColumn();

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE usuario_id = ? AND concluida = 0 ORDER BY data_criacao ASC");
$stmt->execute([$id_usuario]);
$tarefas_pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="bloco">
    <h2>Olá, <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h2>

    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; margin-bottom: 40px;">
        
        <div class="cartoes" style="flex: 1; min-width: 300px; text-align: center;">
            <h3>Progresso</h3>
            <div style="max-width: 250px; margin: 0 auto;">
                <canvas id="graficoTarefas"></canvas>
            </div>
        </div>

        <div class="cartoes" style="flex: 1; min-width: 300px;">
            <h3>Resumo</h3>
            <p>Você tem <strong><?php echo $pend; ?></strong> tarefas pendentes.</p>
            <br>
            <a href="adicionar_tarefa.php" class="botoes botao-sucesso largura-100" style="margin-bottom: 10px;">+ Nova Tarefa</a>
            <a href="tarefas.php" class="botoes primeiro-botao largura-100">Ver Todas</a>
        </div>
    </div>

    <h3 style="border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px;">
        Tarefas Pendentes
    </h3>

    <?php if (count($tarefas_pendentes) > 0): ?>
        <?php foreach ($tarefas_pendentes as $t): ?>
            <div class="cartoes" style="display: flex; justify-content: space-between; align-items: center; padding: 15px; border-left: 5px solid #ffc107;">
                
                <div style="flex: 1; padding-right: 15px;">
                    <h4 style="margin-bottom: 5px; margin-top: 0;"><?php echo htmlspecialchars($t['titulo']); ?></h4>
                    <small style="color: #666;"><?php echo htmlspecialchars($t['descricao']); ?></small>
                </div>

                <div class="ajuste-acoes" style="white-space: nowrap;">
                    <a href="acoes.php?acao=concluir&id=<?php echo $t['id']; ?>" class="botoes botao-sucesso botao-pequeno" title="Concluir Tarefa">
                        ✓ Concluir
                    </a>
                    
                    <a href="editar_tarefa.php?id=<?php echo $t['id']; ?>" class="botoes botao-aviso botao-pequeno">
                        Editar
                    </a>

                    <a href="acoes.php?acao=excluir&id=<?php echo $t['id']; ?>" class="botoes botao-erro botao-pequeno" onclick="return confirm('Tem certeza?')">
                        X
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="cartoes" style="text-align: center; background-color: #e9f7ef; border-color: #28a745;">
            <h4 style="color: #28a745;">Tudo em dia! Você pode curtir as ferias da alfaunipac.</h4>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('graficoTarefas'), {
        type: 'doughnut',
        data: {
            labels: ['Pendentes', 'Concluídas'],
            datasets: [{
                data: [<?php echo $pend; ?>, <?php echo $conc; ?>],
                backgroundColor: ['#ffc107', '#28a745']
            }]
        }
    });
</script>

<?php require 'includes/rodape.php'; ?>