<?php foreach ($erros as $erro): ?>
  <div class="msg erro"><?= e($erro) ?></div>
<?php endforeach; ?>

<form method="post">
  <label>Aluno</label>
  <select name="aluno_id" required>
    <option value="">Selecione...</option>
    <?php foreach ($alunos as $a): ?>
      <option value="<?= $a['id'] ?>" <?= (int)$o['aluno_id'] === (int)$a['id'] ? 'selected' : '' ?>>
        <?= e($a['nome']) ?> — <?= e($a['turma']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Data da ocorrência</label>
  <input type="date" name="data_ocorrencia" value="<?= e($o['data_ocorrencia']) ?>" max="<?= date('Y-m-d') ?>" required>

  <label>Tipo</label>
  <select name="tipo" required>
    <?php foreach (TIPOS as $t): ?>
      <option <?= $o['tipo'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Gravidade</label>
  <select name="gravidade" required>
    <?php foreach (GRAVIDADES as $g): ?>
      <option <?= $o['gravidade'] === $g ? 'selected' : '' ?>><?= e($g) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Descrição do ocorrido</label>
  <textarea name="descricao" rows="4" required><?= e($o['descricao']) ?></textarea>

  <label>Medida aplicada</label>
  <textarea name="medida_aplicada" rows="3"><?= e($o['medida_aplicada']) ?></textarea>

  <label>Responsável pelo registro</label>
  <input type="text" name="responsavel" maxlength="100" value="<?= e($o['responsavel']) ?>" required>

  <p>
    <button class="btn verde" type="submit"><?= e($acao) ?></button>
    <a class="btn sec" href="index.php">Cancelar</a>
  </p>
</form>
