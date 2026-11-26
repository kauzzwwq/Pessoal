<?php
function validar_ocorrencia(PDO $pdo, array $post): array
{
    $d = [
        'aluno_id'        => (int)($post['aluno_id'] ?? 0),
        'data_ocorrencia' => trim($post['data_ocorrencia'] ?? ''),
        'tipo'            => $post['tipo'] ?? '',
        'gravidade'       => $post['gravidade'] ?? '',
        'descricao'       => trim($post['descricao'] ?? ''),
        'medida_aplicada' => trim($post['medida_aplicada'] ?? ''),
        'responsavel'     => trim($post['responsavel'] ?? ''),
    ];
    $erros = [];

    $existe = $pdo->prepare('SELECT COUNT(*) FROM alunos WHERE id = ?');
    $existe->execute([$d['aluno_id']]);
    if (!$existe->fetchColumn()) $erros[] = 'Selecione um aluno válido.';

    $dt = DateTime::createFromFormat('Y-m-d', $d['data_ocorrencia']);
    if (!$dt || $dt->format('Y-m-d') !== $d['data_ocorrencia']) {
        $erros[] = 'Data inválida.';
    } elseif ($d['data_ocorrencia'] > date('Y-m-d')) {
        $erros[] = 'A data não pode ser no futuro.';
    }

    if (!in_array($d['tipo'], TIPOS, true))             $erros[] = 'Tipo inválido.';
    if (!in_array($d['gravidade'], GRAVIDADES, true))   $erros[] = 'Gravidade inválida.';
    if ($d['descricao'] === '')                         $erros[] = 'Descreva o ocorrido.';
    if ($d['responsavel'] === '')                       $erros[] = 'Informe o responsável pelo registro.';

    return [$d, $erros];
}

function listar_alunos(PDO $pdo): array
{
    return $pdo->query(
        'SELECT a.id, a.nome, t.nome AS turma
           FROM alunos a JOIN turmas t ON t.id = a.turma_id
          ORDER BY t.nome, a.nome'
    )->fetchAll();
}
