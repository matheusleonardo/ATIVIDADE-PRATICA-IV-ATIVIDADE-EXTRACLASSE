<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="menu">
    <div class="bloco">
        <ul>
            <li><a href="painel.php">Dashboard</a></li>
            <li><a href="tarefas.php">Tarefas</a></li>
            <li><a href="adicionar_tarefa.php">Nova Tarefa</a></li>
            <li><a href="logout.php" class="botao-sair">Sair</a></li>
        </ul>
    </div>
</nav>