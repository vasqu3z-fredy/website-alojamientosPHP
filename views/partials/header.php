<?php
require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/auth.php';
auth_start();
$u = auth_user();
?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Alojamientos</title>
  <link rel="stylesheet" href="https://unpkg.com/mvp.css">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23007bff'/%3E%3Ctext x='50' y='65' font-size='60' text-anchor='middle' fill='white'%3EA%3C/text%3E%3C/svg%3E">


  <style>
    body {
  background-color: #121212;
  color: #eaeaea;
}
.cards { 
  display:grid; gap:1rem; 
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); 
}
.card  { 
  border:1px solid #aea8a8ff; 
  border-radius:12px; 
  padding:1rem; 
  background:#1e1e1e; 
  color:#eaeaea;
}
.card img { 
  width:100%; height:160px; 
  object-fit:cover; border-radius:8px; 
}
.muted { color:#aaa; font-size:0.9rem; }
form.inline { display:inline; }
a { color:#4da3ff; }

  </style>
</head>
<body>
<header>
  
  <nav>
    <a href="/?r=home"><strong>🏠 Alojamientos</strong></a>
    <ul>
      <?php if ($u): ?>
        <li>Hola, <?= e($u['name']) ?></li>
        <li><a href="/?r=account">Mi cuenta</a></li>
        <?php if (auth_is_admin()): ?>
          <li><a href="/?r=admin_add">Agregar alojamiento</a></li>
        <?php endif; ?>
        <li><a href="/?r=logout">Salir</a></li>
      <?php else: ?>
        <li><a href="/?r=login">Ingresar</a></li>
        <li><a href="/?r=register">Crear cuenta</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>
<main>
