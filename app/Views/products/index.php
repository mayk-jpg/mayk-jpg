<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Produtos</h3>
  <a href="/produtos/novo" class="btn btn-primary">Novo Produto</a>
  </div>

<div class="table-responsive">
  <table class="table table-striped datatable">
    <thead>
      <tr>
        <th>SKU</th>
        <th>Nome</th>
        <th>Categoria</th>
        <th>Unidade</th>
        <th>Estoque Mínimo</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p['sku']) ?></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['category_name'] ?? '-') ?></td>
          <td><?= htmlspecialchars($p['unit_abbr'] ?? '-') ?></td>
          <td><?= number_format((float)$p['min_stock'], 3, ',', '.') ?></td>
          <td>
            <a class="btn btn-sm btn-outline-secondary" href="/produtos/editar?id=<?= (int)$p['id'] ?>">Editar</a>
            <form action="/produtos/excluir" method="post" class="d-inline" onsubmit="return confirm('Excluir este produto?')">
              <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>

