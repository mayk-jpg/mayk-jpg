<div class="d-flex justify-content-between align-items-center mb-3">
	<h3 class="mb-0">Produtos</h3>
	<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">Novo Produto</button>
</div>

<table class="table table-striped datatable">
	<thead>
		<tr>
			<th>ID</th>
			<th>Nome</th>
			<th>SKU</th>
			<th>Unidade</th>
			<th>Preço</th>
			<th>Criado em</th>
			<th>Ações</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($rows as $r): ?>
			<tr>
				<td><?= (int) $r['id'] ?></td>
				<td><?= htmlspecialchars($r['name']) ?></td>
				<td><?= htmlspecialchars($r['sku']) ?></td>
				<td><?= htmlspecialchars($r['unit']) ?></td>
				<td><?= number_format((float) $r['price'], 2, ',', '.') ?></td>
				<td><?= htmlspecialchars($r['created_at']) ?></td>
				<td class="table-actions">
					<button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit"
						data-id="<?= (int) $r['id'] ?>"
						data-name="<?= htmlspecialchars($r['name']) ?>"
						data-sku="<?= htmlspecialchars($r['sku']) ?>"
						data-unit="<?= htmlspecialchars($r['unit']) ?>"
						data-price="<?= number_format((float) $r['price'], 2, ',', '.') ?>">
						Editar
					</button>
					<form action="/products/delete" method="post" class="d-inline" onsubmit="return confirm('Remover produto?');">
						<input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
						<button class="btn btn-sm btn-outline-danger">Excluir</button>
					</form>
				</td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>

<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<form method="post" action="/products/create">
				<div class="modal-header">
					<h5 class="modal-title">Novo Produto</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Nome</label>
						<input name="name" class="form-control" required>
					</div>
					<div class="mb-3">
						<label class="form-label">SKU</label>
						<input name="sku" class="form-control" required>
					</div>
					<div class="row g-2">
						<div class="col-md-6">
							<label class="form-label">Unidade</label>
							<input name="unit" class="form-control" value="un">
						</div>
						<div class="col-md-6">
							<label class="form-label">Preço</label>
							<input name="price" class="form-control mask-money" value="0,00">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancelar</button>
					<button class="btn btn-primary" type="submit">Salvar</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<form method="post" action="/products/update">
				<input type="hidden" name="id" id="edit-id">
				<div class="modal-header">
					<h5 class="modal-title">Editar Produto</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Nome</label>
						<input name="name" id="edit-name" class="form-control" required>
					</div>
					<div class="mb-3">
						<label class="form-label">SKU</label>
						<input name="sku" id="edit-sku" class="form-control" required>
					</div>
					<div class="row g-2">
						<div class="col-md-6">
							<label class="form-label">Unidade</label>
							<input name="unit" id="edit-unit" class="form-control">
						</div>
						<div class="col-md-6">
							<label class="form-label">Preço</label>
							<input name="price" id="edit-price" class="form-control mask-money">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancelar</button>
					<button class="btn btn-primary" type="submit">Salvar</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	document.getElementById('modalEdit').addEventListener('show.bs.modal', function (event) {
		const btn = event.relatedTarget;
		document.getElementById('edit-id').value = btn.getAttribute('data-id');
		document.getElementById('edit-name').value = btn.getAttribute('data-name');
		document.getElementById('edit-sku').value = btn.getAttribute('data-sku');
		document.getElementById('edit-unit').value = btn.getAttribute('data-unit');
		document.getElementById('edit-price').value = btn.getAttribute('data-price');
	});
</script>