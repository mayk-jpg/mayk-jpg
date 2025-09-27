<h3 class="mb-3">Saída de estoque (PEPS)</h3>
<form method="post" action="/estoque/saida">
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
    <div class="col-md-9">
      <label class="form-label">Observação</label>
      <input type="text" name="notes" class="form-control" placeholder="Pedido, cliente, etc.">
    </div>
  </div>
  <button class="btn btn-danger mt-3" type="submit">Registrar saída</button>
</form>

