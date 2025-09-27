<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Novo Produto</h3>
  <a href="/produtos" class="btn btn-outline-secondary">Voltar</a>
  </div>

<form method="post" action="/produtos">
  <div class="row g-3">
    <div class="col-md-3">
      <label class="form-label">SKU</label>
      <input type="text" name="sku" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Nome</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Estoque mínimo</label>
      <input type="text" name="min_stock" class="form-control" value="0,000">
    </div>
    <div class="col-md-4">
      <label class="form-label">Categoria</label>
      <select name="category_id" class="form-select select2">
        <option value="">-</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Unidade</label>
      <select name="unit_id" class="form-select select2">
        <option value="">-</option>
        <?php foreach ($units as $u): ?>
          <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['abbreviation']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <button class="btn btn-primary mt-3" type="submit">Salvar</button>
</form>

