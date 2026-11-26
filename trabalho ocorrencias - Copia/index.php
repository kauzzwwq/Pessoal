<?php
require 'includes/conexao.php';
require 'includes/validacao.php';

$turma_id = (int)($_GET['turma_id'] ?? 0);
$aluno_id = (int)($_GET['aluno_id'] ?? 0);

$sql = 'SELECT o.*, a.nome AS aluno, a.matricula, t.nome AS turma
          FROM ocorrencias o
          JOIN alunos a ON a.id = o.aluno_id
          JOIN turmas t ON t.id = a.turma_id
         WHERE 1=1';
$params = [];
if ($turma_id) { $sql .= ' AND t.id = ?'; $params[] = $turma_id; }
if ($aluno_id) { $sql .= ' AND a.id = ?'; $params[] = $aluno_id; }
$sql .= ' ORDER BY o.data_ocorrencia DESC, o.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ocorrencias = $stmt->fetchAll();

$turmas = $pdo->query('SELECT id, nome FROM turmas ORDER BY nome')->fetchAll();
$alunos = listar_alunos($pdo);

require 'includes/header.php';
?>
<div class="card">
  <form class="filtros" method="get">
    <div>
      <label>Turma</label>
      <select name="turma_id">
        <option value="0">Todas</option>
        <?php foreach ($turmas as $t): ?>
          <option value="<?= $t['id'] ?>" <?= $turma_id === (int)$t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label>Aluno</label>
      <select name="aluno_id">
        <option value="0">Todos</option>
        <?php foreach ($alunos as $a): ?>
          <option value="<?= $a['id'] ?>" <?= $aluno_id === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['nome']) ?> (<?= e($a['turma']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="flex:0">
      <button class="btn" type="submit">Filtrar</button>
      <a class="btn sec" href="index.php">Limpar</a>
    </div>
  </form>
</div>

<div class="card">
  <div class="topo-lista">
    <a class="btn verde" href="nova.php">+ Nova ocorrência</a>
    <strong><?= count($ocorrencias) ?> registro(s)</strong>
  </div>

  <?php if (!$ocorrencias): ?>
    <p>Nenhuma ocorrência encontrada.</p>
  <?php else: ?>
  <table>
    <tr>
      <th>Data</th><th>Aluno / Turma</th><th>Tipo</th><th>Descrição</th>
      <th>Medida aplicada</th><th>Responsável</th><th>Ações</th>
    </tr>
    <?php foreach ($ocorrencias as $o): ?>
    <tr>
      <td><?= date('d/m/Y', strtotime($o['data_ocorrencia'])) ?></td>
      <td><?= e($o['aluno']) ?><br><small><?= e($o['turma']) ?> · mat. <?= e($o['matricula']) ?></small></td>
      <td><?= e($o['tipo']) ?><br><span class="tag <?= e($o['gravidade']) ?>"><?= e($o['gravidade']) ?></span></td>
      <td><?= nl2br(e($o['descricao'])) ?></td>
      <td><?= nl2br(e($o['medida_aplicada'])) ?: '—' ?></td>
      <td><?= e($o['responsavel']) ?></td>
      <td>
        <a class="btn" href="editar.php?id=<?= $o['id'] ?>">Editar</a>
        <form class="inline" method="post" action="excluir.php"
              onsubmit="return confirm('Excluir esta ocorrência? Esta ação não pode ser desfeita.');">
          <input type="hidden" name="id" value="<?= $o['id'] ?>">
          <button class="btn verm" type="submit">Excluir</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
