<?php
$title = 'TEXTILIA AI - Pedidos';
$active = 'pedidos';
require __DIR__ . '/layout_top.php';
?>
<div class="row g-4">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Consulta de pedidos</h5>
        <span class="badge text-bg-primary">RF02</span>
      </div>
      <div class="card-body">
        <p class="text-muted">Ingrese el código del pedido para ver etapa, ubicación y avance registrado.</p>
        <form id="pedidoForm" class="d-flex gap-2 mb-3">
          <input id="codigoPedido" class="form-control" placeholder="Ej: PED-001" maxlength="20" required>
          <button class="btn btn-primary" type="submit">Buscar</button>
        </form>
        <div id="pedidoResult" class="result-box text-muted">Sin consulta aún.</div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header bg-white fw-semibold">Pedidos de prueba</div>
      <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
          <thead><tr><th>Código</th><th>Etapa</th><th>Ubicación</th><th>Avance</th></tr></thead>
          <tbody>
            <?php
            require_once __DIR__ . '/../config/conexion.php';
            $rows = db()->query('SELECT codigo, etapa, ubicacion, avance, estado FROM pedidos ORDER BY codigo')->fetchAll();
            foreach ($rows as $r): ?>
              <tr>
                <td><button class="btn btn-link btn-sm p-0 pedido-quick" data-code="<?php echo e($r['codigo']); ?>"><?php echo e($r['codigo']); ?></button></td>
                <td><?php echo e($r['etapa']); ?></td>
                <td><?php echo e($r['ubicacion']); ?></td>
                <td><?php echo (int)$r['avance']; ?>%</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>window.PAGE='pedidos';</script>
<?php require __DIR__ . '/layout_bottom.php'; ?>
