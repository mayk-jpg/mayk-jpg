<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="mb-0">Saídas (PEPS)</h3>
</div>

<form class="row g-2 mb-4" method="post" action="/stock/saidas/create">
	<div class="col-md-5">
		<label class="form-label">Produto</label>
		<select class="form-select select2" name="product_id" required>
			<option value="">Selecione...</option>
			<?php foreach ($products as $p): ?>
				<option value="<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-2">
		<label class="form-label">Quantidade</label>
		<input class="form-control" name="quantity" value="1" required>
	</div>
	<div class="col-md-4">
		<label class="form-label">Motivo</label>
		<input class="form-control" name="reason" placeholder="Venda, consumo interno, etc.">
	</div>
	<div class="col-md-1 d-grid">
		<label class="form-label">&nbsp;</label>
		<button class="btn btn-primary">Registrar</button>
	</div>
</form>

<table class="table table-striped datatable">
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
		<?php foreach ($rows as $r): ?>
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