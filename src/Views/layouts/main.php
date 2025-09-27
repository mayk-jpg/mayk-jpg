<?php /** @var string $contentView */ ?>
<!doctype html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Estoque MVC</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.datatables.net/v/bs5/dt-2.0.7/datatables.min.css" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<link href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css" rel="stylesheet" />
	<link href="/assets/css/app.css" rel="stylesheet">
</head>
<body>
	<nav class="navbar navbar-expand-lg bg-body-tertiary mb-3">
		<div class="container-fluid">
			<a class="navbar-brand" href="/">Estoque MVC</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav me-auto mb-2 mb-lg-0">
					<li class="nav-item"><a class="nav-link" href="/products">Produtos</a></li>
					<li class="nav-item"><a class="nav-link" href="/stock/entradas">Entradas</a></li>
					<li class="nav-item"><a class="nav-link" href="/stock/saidas">Saídas</a></li>
					<li class="nav-item"><a class="nav-link" href="/reports">Relatórios</a></li>
				</ul>
				<ul class="navbar-nav">
					<?php if (!empty($_SESSION['user'])): ?>
						<li class="nav-item"><span class="navbar-text me-2">Olá, <?= htmlspecialchars($_SESSION['user']['name']) ?></span></li>
						<li class="nav-item"><a class="btn btn-outline-danger btn-sm" href="/logout">Sair</a></li>
					<?php else: ?>
						<li class="nav-item"><a class="btn btn-outline-primary btn-sm me-2" href="/login">Entrar</a></li>
						<li class="nav-item"><a class="btn btn-primary btn-sm" href="/register">Cadastrar</a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</nav>
	<div class="container">
		<?php include __DIR__ . '/../partials/flash.php'; ?>
		<?php include $contentView; ?>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdn.datatables.net/v/bs5/dt-2.0.7/datatables.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
	<script src="/assets/js/app.js"></script>
</body>
</html>