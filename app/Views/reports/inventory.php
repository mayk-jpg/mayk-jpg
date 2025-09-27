<h3>Inventário</h3>
<table class="table table-striped datatable">
  <thead>
    <tr>
      <th>SKU</th>
      <th>Produto</th>
      <th>Qtd</th>
      <th>Total</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['sku']) ?></td>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= number_format((float)$r['qty'], 3, ',', '.') ?></td>
        <td>R$ <?= number_format((float)$r['total'], 2, ',', '.') ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

