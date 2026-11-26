<?php
require 'includes/conexao.php';
require 'includes/validacao.php';

$o = [
    'aluno_id' => (int)($_GET['aluno_id'] ?? 0),
    'data_ocorrencia' => date('Y-m-d'),
    'tipo' => TIPOS[0], 'gravidade' => GRAVIDADES[0],
    'descricao' => '', 'medida_aplicada' => '', 'responsavel' => '',
];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$o, $erros] = validar_ocorrencia($pdo, $_POST);
    if (!$erros) {
        $stmt = $pdo->prepare(
            'INSERT INTO ocorrencias
               (aluno_id, data_ocorrencia, tipo, gravidade, descricao, medida_aplicada, responsavel)
             VALUES (?,?,?,?,?,?,?)'
        );
        $stmt->execute([
            $o['aluno_id'], $o['data_ocorrencia'], $o['tipo'], $o['gravidade'],
            $o['descricao'], $o['medida_aplicada'] ?: null, $o['responsavel'],
        ]);
        flash('Ocorrência registrada com sucesso!');
        header('Location: index.php');
        exit;
    }
}

$alunos = listar_alunos($pdo);
$acao = 'Registrar ocorrência';
require 'includes/header.php';
?>
<div class="card">
  <h2>Nova ocorrência</h2>
  <?php require 'includes/form.php'; ?>
</div>
<?php require 'includes/footer.php'; ?>
