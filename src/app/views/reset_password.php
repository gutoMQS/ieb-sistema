<div id="login-screen" class="login-shell">
  <main class="login-panel" aria-labelledby="reset-title">
    <img class="login-logo" src="img/nova-logo.png" alt="Instituto Eurípedes Barsanulfo" />
    <div class="login-heading">
      <p class="eyebrow">Recuperação</p>
      <h1 id="reset-title">Criar nova senha</h1>
      <p>Digite e confirme sua nova senha para voltar a acessar o sistema.</p>
    </div>

    <?php if ($resetError !== ''): ?>
      <p class="login-error" role="alert"><?= h($resetError) ?></p>
    <?php endif; ?>

    <?php if (!$resetTokenValid): ?>
      <p class="login-error" role="alert">Link de recuperação inválido ou expirado.</p>
      <div class="login-form">
        <a class="primary-button text-button" href="index.php?page=esqueci_senha">Solicitar novo link</a>
        <a class="secondary-link text-center" href="index.php">Voltar para o login</a>
      </div>
    <?php else: ?>
      <form class="login-form" method="post" action="index.php?page=redefinir_senha&amp;token=<?= h($resetToken) ?>">
        <input type="hidden" name="form" value="reset_password" />
        <div class="field">
          <label for="new-password">Nova senha</label>
          <input id="new-password" name="senha" type="password" autocomplete="new-password" required />
        </div>
        <div class="field">
          <label for="new-password-confirmation">Confirmar senha</label>
          <input id="new-password-confirmation" name="confirmacao_senha" type="password" autocomplete="new-password" required />
        </div>

        <button class="primary-button" type="submit">Salvar nova senha</button>
        <a class="secondary-link text-center" href="index.php">Voltar para o login</a>
      </form>
    <?php endif; ?>
  </main>
</div>
