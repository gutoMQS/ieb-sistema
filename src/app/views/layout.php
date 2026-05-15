<div id="app-screen" class="app-shell">
  <?php require __DIR__ . '/partials/sidebar.php'; ?>

  <main class="workspace">
    <header class="topbar">
      <button id="menu-toggle" class="icon-button menu-toggle" type="button" aria-label="Abrir menu" title="Abrir menu">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
      </button>
      <div>
        <p class="eyebrow">Bem-vindo</p>
        <h1>Olá, <?= h($userName) ?></h1>
      </div>
      <details class="user-menu">
        <summary class="user-chip" aria-label="Usuário logado">
          <span><?= h($userInitials) ?></span>
          <strong><?= h($userName) ?></strong>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
        </summary>
        <div class="user-menu-panel">
          <button type="button" data-open-password-dialog>Alterar senha</button>
          <a href="index.php?logout=1">Sair</a>
        </div>
      </details>
    </header>

    <?php if ($flash): ?>
      <p class="flash-message <?= h($flash['type']) ?>" role="status"><?= h($flash['message']) ?></p>
    <?php endif; ?>

    <?php require $viewFile; ?>
  </main>

  <dialog class="confirm-dialog" id="confirm-dialog" aria-labelledby="confirm-dialog-title">
    <form method="dialog" class="confirm-dialog-panel">
      <div class="confirm-dialog-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24">
          <path d="M12 9v4" />
          <path d="M12 17h.01" />
          <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
        </svg>
      </div>
      <div>
        <h2 id="confirm-dialog-title">Confirmar ação</h2>
        <p id="confirm-dialog-message">Tem certeza que deseja continuar?</p>
      </div>
      <div class="confirm-dialog-actions">
        <button class="secondary-button" value="cancel" type="submit">Cancelar</button>
        <button class="danger-button" id="confirm-dialog-submit" value="confirm" type="submit">Excluir</button>
      </div>
    </form>
  </dialog>

  <dialog class="info-dialog" id="change-password-dialog" aria-labelledby="change-password-title">
    <form method="post" action="index.php" class="info-dialog-panel password-dialog-form">
      <input type="hidden" name="form" value="alterar_senha" />
      <input type="hidden" name="redirect_to" value="<?= h($_SERVER['REQUEST_URI'] ?? 'index.php') ?>" />
      <div class="info-dialog-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M15 7a4 4 0 1 0-4 4" /><path d="m14 10 7-7" /><path d="m21 3-3 3" /><path d="M5 13v6" /><path d="M3 15h4" /></svg>
      </div>
      <div>
        <h2 id="change-password-title">Alterar senha</h2>
        <p>Informe sua senha atual e escolha uma nova senha de acesso.</p>
      </div>
      <div class="field form-grid-wide">
        <label for="current-password">Senha atual</label>
        <input id="current-password" name="senha_atual" type="password" autocomplete="current-password" required />
      </div>
      <div class="field form-grid-wide">
        <label for="new-password">Nova senha</label>
        <input id="new-password" name="nova_senha" type="password" autocomplete="new-password" minlength="6" required />
      </div>
      <div class="field form-grid-wide">
        <label for="confirm-new-password">Confirmar nova senha</label>
        <input id="confirm-new-password" name="confirmacao_senha" type="password" autocomplete="new-password" minlength="6" required />
      </div>
      <div class="info-dialog-actions">
        <button class="secondary-button" value="cancel" type="button" data-close-password-dialog>Cancelar</button>
        <button class="primary-button" type="submit">Salvar senha</button>
      </div>
    </form>
  </dialog>
</div>
