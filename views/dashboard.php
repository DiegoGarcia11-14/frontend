<?php
$title = 'TEXTILIA AI - Inicio';
$active = 'dashboard';
require __DIR__ . '/layout_top.php';
require_once __DIR__ . '/../config/conexion.php';
$pdo = db();
$stats = [
  'conocimientos' => (int)$pdo->query('SELECT COUNT(*) FROM base_conocimientos WHERE estado=1')->fetchColumn(),
  'pedidos' => (int)$pdo->query('SELECT COUNT(*) FROM pedidos')->fetchColumn(),
  'incidencias' => (int)$pdo->query("SELECT COUNT(*) FROM incidencias WHERE estado='Activo'")->fetchColumn(),
  'consultas' => (int)$pdo->query('SELECT COUNT(*) FROM consultas')->fetchColumn(),
];
?>
<div class="d-flex align-items-end justify-content-between mb-4 dashboard-hero">
  <div>
    <div class="app-kicker">Textil del Valle · Operaciones</div>
    <h2 class="dashboard-title mb-1">Hola, <?php echo e($user['nombre']); ?></h2>
    <p class="text-muted mb-0">Tu espacio rápido para resolver dudas, revisar pedidos y reportar incidencias.</p>
  </div>
  <div class="dashboard-badge"><i class="bi bi-stars"></i> Turno activo</div>
</div>

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="stat-label"><i class="bi bi-journal-check"></i> Conocimientos activos</div><div class="stat-value"><?php echo $stats['conocimientos']; ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="stat-label"><i class="bi bi-box-seam"></i> Pedidos registrados</div><div class="stat-value"><?php echo $stats['pedidos']; ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="stat-label"><i class="bi bi-exclamation-triangle"></i> Tipos de incidencia</div><div class="stat-value"><?php echo $stats['incidencias']; ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card stat-card"><div class="card-body"><div class="stat-label"><i class="bi bi-chat-dots"></i> Consultas registradas</div><div class="stat-value"><?php echo $stats['consultas']; ?></div></div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card h-100 app-module-card">
      <div class="card-body">
        <div class="module-icon"><i class="bi bi-robot"></i></div>
        <h5 class="card-title">Asistente de procedimientos</h5>
        <p class="text-muted">Pregunta cómo operar sin salir de tu puesto. Recibes una respuesta con fuente y versión.</p>
        <a href="chat.php" class="btn app-btn">Ir al asistente</a>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100 app-module-card">
      <div class="card-body">
        <div class="module-icon"><i class="bi bi-box-seam"></i></div>
        <h5 class="card-title">Seguimiento de pedidos</h5>
        <p class="text-muted">Ingresa el código y conoce etapa, ubicación y avance al instante.</p>
        <a href="pedidos.php" class="btn app-btn-outline">Consultar pedido</a>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100 app-module-card">
      <div class="card-body">
        <div class="module-icon"><i class="bi bi-exclamation-diamond"></i></div>
        <h5 class="card-title">Incidencias y responsables</h5>
        <p class="text-muted">No adivines a quién avisar: el sistema te indica el área responsable según el tipo de incidencia.</p>
        <a href="incidencias.php" class="btn app-btn-outline">Ver incidencias</a>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100 app-module-card">
      <div class="card-body">
        <div class="module-icon"><i class="bi bi-clock-history"></i></div>
        <h5 class="card-title">Historial y trazabilidad</h5>
        <p class="text-muted">Consulta tus preguntas anteriores y las derivaciones pendientes.</p>
        <a href="historial.php" class="btn app-btn-outline">Ver historial</a>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/layout_bottom.php'; ?>

