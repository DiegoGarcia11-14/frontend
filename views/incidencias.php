<?php
$title = 'TEXTILIA AI - Incidencias';
$active = 'incidencias';
require __DIR__ . '/layout_top.php';
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Identificar responsable</h5>
        <span class="badge text-bg-warning text-dark">RF03</span>
      </div>
      <div class="card-body">
        <p class="text-muted">Escriba o elija una incidencia de planta para identificar al responsable y el canal de reporte.</p>
        <form id="incForm" class="d-flex gap-2 mb-3">
          <input id="tipoInc" class="form-control" list="tiposInc" placeholder="Ej: Rotura de hilos, pinchazo con aguja, falta de avíos" required>
          <datalist id="tiposInc">
            <option value="Fallas en maquinaria y calibración"></option>
            <option value="Problemas con materia prima"></option>
            <option value="Reprocesos y cuellos de botella"></option>
            <option value="Lesiones ergonómicas"></option>
            <option value="Accidentes mecánicos leves"></option>
            <option value="Condiciones ambientales"></option>
            <option value="Presión por metas y eficiencia"></option>
            <option value="Falta de orden y abastecimiento"></option>
            <option value="Canales de reporte"></option>
          </datalist>
          <button class="btn btn-primary" type="submit">Consultar</button>
        </form>
        <div id="incResult" class="result-box text-muted">Sin consulta aún.</div>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header bg-white fw-semibold">Matriz de incidencias</div>
      <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
          <thead><tr><th>Tipo</th><th>Responsable</th><th>Área</th><th>Prioridad</th></tr></thead>
          <tbody id="incTableBody">
            <tr><td colspan="4" class="text-muted">Cargando...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>window.PAGE='incidencias';</script>
<?php require __DIR__ . '/layout_bottom.php'; ?>
