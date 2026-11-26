<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ocorrências e Advertências Escolares</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='12' fill='%231351b4'/%3E%3Crect x='18' y='14' width='28' height='38' rx='4' fill='%23fff'/%3E%3Crect x='25' y='10' width='14' height='8' rx='3' fill='%23ffcd07'/%3E%3Crect x='23' y='26' width='18' height='3' fill='%231351b4'/%3E%3Crect x='23' y='33' width='18' height='3' fill='%231351b4'/%3E%3Crect x='23' y='40' width='12' height='3' fill='%231351b4'/%3E%3C/svg%3E">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
  :root{
    --azul:#1351b4;--azul-escuro:#071d41;--azul-claro:#edf5ff;
    --amarelo:#ffcd07;--verde:#168821;--vermelho:#e52207;
    --cinza:#636363;--borda:#d9d9d9;--fundo:#f8f8f8;
  }
  *{box-sizing:border-box}
  body{font-family:"Rawline","Segoe UI",Arial,sans-serif;background:var(--fundo);margin:0;color:#333;font-size:15px;line-height:1.45}
  .faixa{background:var(--azul-escuro);color:#fff;font-size:12px;padding:6px 32px;letter-spacing:.3px}
  .faixa i{margin-right:6px}
  header{background:#fff;border-bottom:4px solid var(--amarelo);padding:16px 32px;display:flex;align-items:center;gap:14px;box-shadow:0 2px 6px #0001}
  header .marca{width:44px;height:44px;border-radius:8px;background:var(--azul);color:#fff;display:flex;align-items:center;justify-content:center;font-size:24px}
  header a{color:var(--azul);text-decoration:none;font-size:22px;font-weight:700;line-height:1.1}
  header small{display:block;color:var(--cinza);font-size:13px;font-weight:400;margin-top:2px}
  main{max-width:1150px;margin:26px auto;padding:0 20px}
  h2{color:var(--azul-escuro);margin:0 0 6px;font-size:22px}
  .card{background:#fff;border:1px solid var(--borda);border-radius:8px;padding:22px;box-shadow:0 1px 4px #0001;margin-bottom:20px}
  table{width:100%;border-collapse:collapse;font-size:14px}
  th{background:var(--azul-claro);color:var(--azul-escuro);text-align:left;padding:12px 10px;border-bottom:2px solid var(--azul);font-size:13px;text-transform:uppercase;letter-spacing:.3px}
  td{padding:12px 10px;border-bottom:1px solid var(--borda);vertical-align:top}
  tbody tr:nth-child(even) td,table tr:nth-child(even) td{background:#fafcff}
  tr:hover td{background:var(--azul-claro)!important}
  small{color:var(--cinza)}
  label{display:block;margin:14px 0 6px;font-weight:600;font-size:14px;color:var(--azul-escuro)}
  label i{margin-right:6px;color:var(--azul)}
  input,select,textarea{width:100%;padding:10px 12px;border:1px solid #888;border-radius:6px;font:inherit;background:#fff;color:#333}
  input:focus,select:focus,textarea:focus{outline:3px solid #c5d4eb;border-color:var(--azul)}
  .filtros{display:flex;gap:16px;align-items:end;flex-wrap:wrap}
  .filtros div{flex:1;min-width:200px}
  .filtros label{margin-top:0}
  .btn{display:inline-block;padding:9px 22px;border:2px solid var(--azul);border-radius:100px;background:var(--azul);color:#fff;text-decoration:none;cursor:pointer;font:inherit;font-size:14px;font-weight:600;transition:.15s}
  .btn:hover{filter:brightness(1.15)}
  .btn i{margin-right:6px}
  .btn.icone{padding:7px 12px}
  .btn.icone i{margin:0}
  .btn.sec{background:#fff;color:var(--azul)}
  .btn.verm{background:var(--vermelho);border-color:var(--vermelho)}
  .btn.verde{background:var(--verde);border-color:var(--verde)}
  td .btn{padding:5px 14px;font-size:13px;margin-bottom:4px}
  td .btn.icone{padding:7px 12px}
  .msg{padding:12px 16px;border-radius:6px;margin-bottom:16px;border-left:6px solid;font-weight:600}
  .msg i{margin-right:6px}
  .msg.ok{background:#e3f5e1;color:#0f5b17;border-color:var(--verde)}
  .msg.erro{background:#fde8e4;color:#a01a05;border-color:var(--vermelho)}
  .tag{display:inline-block;padding:2px 12px;border-radius:100px;font-size:12px;font-weight:700;color:#fff;margin-top:4px}
  .Leve{background:var(--verde)}
  .Média{background:var(--amarelo);color:#3a3000}
  .Grave{background:var(--vermelho)}
  form.inline{display:inline}
  .topo-lista{display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:14px}
  footer{background:var(--azul-escuro);color:#cfd8e6;text-align:center;padding:18px;font-size:13px;margin-top:40px;border-top:4px solid var(--amarelo)}
</style>
</head>
<body>
<div class="faixa"><i class="fa-solid fa-school"></i> Sistema de Gestão Escolar</div>
<header>
  <div class="marca"><i class="fa-solid fa-clipboard-list"></i></div>
  <div>
    <a href="index.php">Ocorrências e Advertências Escolares</a>
    <small>Registro e acompanhamento disciplinar dos alunos</small>
  </div>
</header>
<main>
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="msg <?= e($_SESSION['flash']['tipo']) ?>">
    <i class="fa-solid <?= $_SESSION['flash']['tipo'] === 'ok' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
    <?= e($_SESSION['flash']['msg']) ?>
  </div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>