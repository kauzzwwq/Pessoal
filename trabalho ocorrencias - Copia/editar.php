<?php
require 'includes/conexao.php';
require 'includes/validacao.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM ocorrencias WHERE id = ?');
$stmt->execute([$id]);
$o = $stmt->fetch();

if (!$o) {
    flash('Ocorrência não encontrada.', 'erro');
    header('Location: index.php');
    exit;
}
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$o, $erros] = validar_ocorrencia($pdo, $_POST);
    if (!$erros) {
        $up = $pdo->prepare(
            'UPDATE ocorrencias
                SET aluno_id=?, data_ocorrencia=?, tipo=?, gravidade=?,
                    descricao=?, medida_aplicada=?, responsavel=?
              WHERE id=?'
        );
        $up->execute([
            $o['aluno_id'], $o['data_ocorrencia'], $o['tipo'], $o['gravidade'],
            $o['descricao'], $o['medida_aplicada'] ?: null, $o['responsavel'], $id,
        ]);
        flash('Ocorrência atualizada com sucesso!');
        header('Location: index.php');
        exit;
    }
}

$alunos = listar_alunos($pdo);
$acao = 'Salvar alterações';
require 'includes/header.php';
?>
<div class="card">
  <h2>Editar ocorrência #<?= $id ?></h2>
  <?php require 'includes/form.php'; ?>
</div>
<?php require 'includes/footer.php'; ?>
