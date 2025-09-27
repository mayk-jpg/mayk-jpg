<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="mb-0">Relatórios</h3>
</div>

<form class="row g-2 mb-4" method="post" action="/reports/movements">
	<div class="col-md-6">
		<label class="form-label">Produto</label>
		<select class="form-select select2" name="product_id">
			<option value="0">Todos</option>
			<?php foreach ($products as $p): ?>
				<option value="<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-2 d-grid">
		<label class="form-label">&nbsp;</label>
		<button class="btn btn-primary">Gerar</button>
	</div>
</form>