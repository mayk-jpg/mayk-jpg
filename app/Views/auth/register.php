<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <h3 class="mb-3">Cadastrar usuário</h3>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="/register">
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Nome</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-12">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Senha</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Confirmar Senha</label>
          <input type="password" name="password2" class="form-control" required>
        </div>
      </div>
      <button class="btn btn-primary mt-3 w-100" type="submit">Cadastrar</button>
    </form>
    <div class="mt-3 text-center">
      <a href="/login">Já tenho conta</a>
    </div>
  </div>
</div>

