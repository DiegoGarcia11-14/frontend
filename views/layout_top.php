<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/helpers.php';
$user = require_login();
$active = $active ?? '';
function nav_active(string $name, string $active): string { return $name === $active ? 'active' : ''; }
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($title ?? 'TEXTILIA AI'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../public/css/app.css" rel="stylesheet">
</head>
<body class="app-page">
<nav class="navbar navbar-expand-lg navbar-dark app-nav shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="dashboard.php"><img src="../logo.png" alt="Textil del Valle" class="nav-logo"> <span>TEXTIL DEL VALLE <span class="brand-sep">/</span> TEXTILIA AI</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link <?php echo nav_active('dashboard',$active); ?>" href="dashboard.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link <?php echo nav_active('chat',$active); ?>" href="chat.php">Asistente</a></li>
        <li class="nav-item"><a class="nav-link <?php echo nav_active('pedidos',$active); ?>" href="pedidos.php">Pedidos</a></li>
        <li class="nav-item"><a class="nav-link <?php echo nav_active('incidencias',$active); ?>" href="incidencias.php">Incidencias</a></li>
        <li class="nav-item"><a class="nav-link <?php echo nav_active('historial',$active); ?>" href="historial.php">Historial</a></li>
        <?php if ($user['rol'] === 'supervisor'): ?>
        <li class="nav-item"><a class="nav-link <?php echo nav_active('conocimientos',$active); ?>" href="conocimientos.php">Banco de conocimientos</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-3 text-white small">
        <span class="opacity-75"><?php echo e($user['nombre']); ?> · <span class="badge app-role-badge"><?php echo e($user['rol']); ?></span></span>
        <a class="btn btn-sm app-logout" href="../logout.php">Salir</a>
      </div>
    </div>
  </div>
</nav>
<main class="container-fluid py-4 px-4">

