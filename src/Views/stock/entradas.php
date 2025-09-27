<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="mb-0">Entradas</h3>
</div>

<form class="row g-2 mb-4" method="post" action="/stock/entradas/create">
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
	<div class="col-md-2">
		<label class="form-label">Custo Unitário</label>
		<input class="form-control mask-money" name="unit_cost" value="0,00" required>
	</div>
	<div class="col-md-2">
		<label class="form-label">Chegada</label>
		<input class="form-control datepicker" name="arrived_at" placeholder="dd/mm/aaaa">
	</div>
	<div class="col-md-1 d-grid">
		<label class="form-label">&nbsp;</label>
		<button class="btn btn-primary">Adicionar</button>
	</div>
</form>

<table class="table table-striped datatable">
	<thead>
		<tr>
			<th>ID</th>
			<th>Produto</th>
			<th>Qtd</th>
			<th>Restante</th>
			<th>Custo</th>
			<th>Chegada</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($rows as $r): ?>
			<tr>
				<td><?= (int) $r['id'] ?></td>
				<td><?= htmlspecialchars($r['product_name']) ?></td>
				<td><?= (float) $r['quantity'] ?></td>
				<td><?= (float) $r['remaining_quantity'] ?></td>
				<td><?= number_format((float) $r['unit_cost'], 2, ',', '.') ?></td>
				<td><?= htmlspecialchars($r['arrived_at']) ?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>