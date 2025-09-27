<!doctype html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<style>
		body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
		h1 { font-size: 18px; margin: 0 0 10px; }
		table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
		th, td { border: 1px solid #999; padding: 4px 6px; }
		th { background: #eee; }
	</style>
</head>
<body>
	<h1>Movimentações <?= isset($product) && $product ? '- ' . htmlspecialchars($product['name']) : '' ?></h1>

	<h3>Entradas</h3>
	<table>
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

	<h3>Saídas</h3>
	<table>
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
</body>
</html>