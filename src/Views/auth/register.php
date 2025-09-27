<div class="row justify-content-center">
	<div class="col-md-5">
		<h3 class="mb-3">Cadastro</h3>
		<form method="post" action="/register">
			<div class="mb-3">
				<label class="form-label">Nome</label>
				<input type="text" name="name" class="form-control" required>
			</div>
			<div class="mb-3">
				<label class="form-label">E-mail</label>
				<input type="email" name="email" class="form-control" required>
			</div>
			<div class="mb-3">
				<label class="form-label">Senha</label>
				<input type="password" name="password" class="form-control" required>
			</div>
			<div class="d-grid gap-2">
				<button class="btn btn-success" type="submit">Cadastrar</button>
				<a href="/login" class="btn btn-link">Já tenho conta</a>
			</div>
		</form>
	</div>
</div>