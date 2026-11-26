<?php
require 'includes/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM ocorrencias WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount()) {
        flash('Ocorrência excluída.');
    } else {
        flash('Ocorrência não encontrada.', 'erro');
    }
}
header('Location: index.php');
exit;
