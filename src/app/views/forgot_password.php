<div id="login-screen" class="login-shell">
  <main class="login-panel" aria-labelledby="forgot-title">
    <img class="login-logo" src="img/nova-logo.png" alt="Instituto Eurípedes Barsanulfo" />
    <div class="login-heading">
      <p class="eyebrow">Recuperação</p>
      <h1 id="forgot-title">Esqueci minha senha</h1>
      <p>Informe o email cadastrado no sistema para receber o link de redefinição.</p>
    </div>

    <?php if ($authMessage !== ''): ?>
      <p class="login-error info" role="status"><?= h($authMessage) ?></p>
    <?php endif; ?>

    <form class="login-form" method="post" action="index.php?page=esqueci_senha">
      <input type="hidden" name="form" value="forgot_password" />
      <div class="field">
        <label for="recovery-email">Email</label>
        <input id="recovery-email" name="email" type="email" autocomplete="email" value="<?= h($_POST['email'] ?? '') ?>" required />
      </div>

      <button class="primary-button" type="submit">Enviar link de recuperação</button>
      <a class="secondary-link text-center" href="index.php">Voltar para o login</a>
    </form>
  </main>
</div>
