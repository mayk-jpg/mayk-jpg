<h3 class="mb-3">Relatórios</h3>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Movimentos</div>
      <div class="card-body">
        <form method="get" action="/relatorios/movimentos" target="_blank" class="row g-2">
          <div class="col-md-5">
            <label class="form-label">De</label>
            <input type="text" name="from" class="form-control datepicker">
          </div>
          <div class="col-md-5">
            <label class="form-label">Até</label>
            <input type="text" name="to" class="form-control datepicker">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100" type="submit">Gerar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Inventário atual</div>
      <div class="card-body">
        <a href="/relatorios/inventario" target="_blank" class="btn btn-primary">Gerar</a>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">CMV (Período)</div>
      <div class="card-body">
        <form method="get" action="/relatorios/cmv" target="_blank" class="row g-2">
          <div class="col-md-5">
            <label class="form-label">De</label>
            <input type="text" name="from" class="form-control datepicker">
          </div>
          <div class="col-md-5">
            <label class="form-label">Até</label>
            <input type="text" name="to" class="form-control datepicker">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100" type="submit">Gerar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

