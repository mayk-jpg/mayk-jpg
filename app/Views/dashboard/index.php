<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted">Produtos cadastrados</div>
            <div class="display-6 fw-bold"><?= (int)$totalProducts ?></div>
          </div>
          <i class="bi bi-box-seam" style="font-size:2rem"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="text-muted">Valor em estoque</div>
        <div class="display-6 fw-bold">R$ <?= number_format((float)$currentStockValue, 2, ',', '.') ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-header">Últimos movimentos</div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped datatable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Data/Hora</th>
            <th>Usuário</th>
            <th>Observação</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($lastMovements as $m): ?>
            <tr>
              <td><?= (int)$m['id'] ?></td>
              <td><?= htmlspecialchars($m['type']) ?></td>
              <td><?= date('d/m/Y H:i', strtotime($m['occurred_at'])) ?></td>
              <td><?= htmlspecialchars($m['user_name'] ?? '-') ?></td>
              <td><?= htmlspecialchars($m['notes'] ?? '') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

