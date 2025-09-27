<div class="row justify-content-center">
	<div class="col-md-4">
		<h3 class="mb-3">Entrar</h3>
		<form method="post" action="/login">
			<div class="mb-3">
				<label class="form-label">E-mail</label>
				<input type="email" name="email" class="form-control" required>
			</div>
			<div class="mb-3">
				<label class="form-label">Senha</label>
				<input type="password" name="password" class="form-control" required>
			</div>
			<div class="d-grid gap-2">
				<button class="btn btn-primary" type="submit">Entrar</button>
				<a href="/register" class="btn btn-link">Criar conta</a>
			</div>
		</form>
	</div>
</div>