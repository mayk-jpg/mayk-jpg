<h3>CMV no período</h3>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-3">
    <label class="form-label">De</label>
    <input type="text" name="from" value="<?= htmlspecialchars($from ?? '') ?>" class="form-control datepicker">
  </div>
  <div class="col-md-3">
    <label class="form-label">Até</label>
    <input type="text" name="to" value="<?= htmlspecialchars($to ?? '') ?>" class="form-control datepicker">
  </div>
  <div class="col-md-2 d-flex align-items-end">
    <button class="btn btn-primary w-100" type="submit">Filtrar</button>
  </div>
  <div class="col-md-4 d-flex align-items-end justify-content-end">
    <a class="btn btn-outline-secondary" target="_blank" href="/relatorios/cmv?from=<?= urlencode($from ?? '') ?>&to=<?= urlencode($to ?? '') ?>">Gerar PDF</a>
  </div>
  </form>

<div class="card">
  <div class="card-body">
    <div class="display-6">Total: R$ <?= number_format((float)$cogs, 2, ',', '.') ?></div>
  </div>
</div>

