<div id="login-screen" class="login-shell">
  <main class="login-panel" aria-labelledby="login-title">
    <img class="login-logo" src="img/nova-logo.png" alt="Instituto Eurípedes Barsanulfo" />
    <div class="login-heading">
      <p class="eyebrow">Sistema IEB</p>
      <h1 id="login-title">Acesso administrativo</h1>
      <p>Entre para acessar cadastros, consultas e relatórios internos.</p>
    </div>

    <?php if ($flash): ?>
      <p class="login-error info" role="status"><?= h($flash['message']) ?></p>
    <?php endif; ?>

    <?php if ($loginError !== ''): ?>
      <p class="login-error" role="alert"><?= h($loginError) ?></p>
    <?php endif; ?>

    <form id="login-form" class="login-form" method="post" action="index.php">
      <div class="field">
        <label for="usuario">Usuário</label>
        <input id="usuario" name="usuario" type="text" autocomplete="username" value="<?= h($_POST['usuario'] ?? '') ?>" required />
      </div>

      <div class="field">
        <label for="senha">Senha</label>
        <div class="password-row">
          <input id="senha" name="senha" type="password" autocomplete="current-password" required />
          <button class="icon-button" id="toggle-password" type="button" aria-label="Mostrar senha" title="Mostrar senha">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </button>
        </div>
      </div>

      <div class="form-options">
        <label class="checkbox-row">
          <input type="checkbox" name="lembrar" />
          <span>Manter conectado</span>
        </label>
        <a href="index.php?page=esqueci_senha">Esqueci minha senha</a>
      </div>

      <button class="primary-button" type="submit">Entrar no sistema</button>
    </form>
  </main>
</div>
