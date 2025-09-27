<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="mb-0">Movimentações<?= isset($product) && $product ? ' - ' . htmlspecialchars($product['name']) : '' ?></h3>
	<a class="btn btn-outline-secondary" href="/reports/movements/pdf?product_id=<?= (int) ($productId ?? 0) ?>" target="_blank">Baixar PDF</a>
</div>

<div class="row">
	<div class="col-md-6">
		<h5>Entradas</h5>
		<table class="table table-sm table-striped">
			<thead>
				<tr>
					<th>ID</th>
					<th>Produto</th>
					<th>Qtd</th>
					<th>Custo</th>
					<th>Chegada</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($entries as $r): ?>
					<tr>
						<td><?= (int) $r['id'] ?></td>
						<td><?= htmlspecialchars($r['product_name']) ?></td>
						<td><?= (float) $r['quantity'] ?></td>
						<td><?= number_format((float) $r['unit_cost'], 2, ',', '.') ?></td>
						<td><?= htmlspecialchars($r['arrived_at']) ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<div class="col-md-6">
		<h5>Saídas</h5>
		<table class="table table-sm table-striped">
			<thead>
				<tr>
					<th>ID</th>
					<th>Produto</th>
					<th>Qtd</th>
					<th>Motivo</th>
					<th>Data</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($exits as $r): ?>
					<tr>
						<td><?= (int) $r['id'] ?></td>
						<td><?= htmlspecialchars($r['product_name']) ?></td>
						<td><?= (float) $r['quantity'] ?></td>
						<td><?= htmlspecialchars((string) $r['reason']) ?></td>
						<td><?= htmlspecialchars($r['issued_at']) ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>