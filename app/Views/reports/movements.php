<h3>Movimentos</h3>
<table class="table table-striped datatable">
  <thead>
    <tr>
      <th>ID</th>
      <th>Tipo</th>
      <th>Data</th>
      <th>Usuário</th>
      <th>Itens</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= htmlspecialchars($r['type']) ?></td>
        <td><?= date('d/m/Y H:i', strtotime($r['occurred_at'])) ?></td>
        <td><?= htmlspecialchars($r['user_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($r['items'] ?? '') ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

