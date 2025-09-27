<h3 class="mb-3">Entrada de estoque</h3>
<form method="post" action="/estoque/entrada">
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Produto</label>
      <select name="product_id" class="form-select select2" required>
        <?php foreach ($products as $p): ?>
          <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Quantidade</label>
      <input type="text" name="quantity" class="form-control" value="1,000" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Custo unitário</label>
      <input type="text" name="cost_unit" class="form-control money" value="0,00" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Validade (opcional)</label>
      <input type="text" name="expires_at" class="form-control datepicker" placeholder="dd/mm/aaaa">
    </div>
    <div class="col-md-9">
      <label class="form-label">Observação</label>
      <input type="text" name="notes" class="form-control" placeholder="Lote, NF, fornecedor, etc.">
    </div>
  </div>
  <button class="btn btn-primary mt-3" type="submit">Registrar entrada</button>
</form>

