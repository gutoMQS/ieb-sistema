<section class="users-layout">
  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Cadastros</p>
        <h2><?= $editingUser ? 'Editar usuário' : 'Novo usuário' ?></h2>
      </div>
      <?php if ($editingUser): ?>
        <a class="secondary-link" href="index.php?page=usuarios">Novo</a>
      <?php endif; ?>
    </div>

    <form class="user-form" method="post" action="index.php?page=usuarios">
      <input type="hidden" name="form" value="usuarios" />
      <input type="hidden" name="action" value="<?= $editingUser ? 'update' : 'create' ?>" />
      <input type="hidden" name="original_usuario" value="<?= h($formUser['usuario']) ?>" />

      <div class="form-grid">
        <div class="field">
          <label for="user-login">Usuário</label>
          <input id="user-login" name="usuario" type="text" maxlength="50" value="<?= h($formUser['usuario']) ?>" required />
        </div>
        <div class="field">
          <label for="user-name">Nome</label>
          <input id="user-name" name="nome" type="text" maxlength="150" value="<?= h($formUser['nome']) ?>" required />
        </div>
        <div class="field">
          <label for="user-email">Email</label>
          <input id="user-email" name="email" type="email" maxlength="150" value="<?= h($formUser['email']) ?>" required />
        </div>
        <div class="field">
          <label for="user-permission">Permissão</label>
          <select id="user-permission" name="permissao">
            <option value="Super Usuário" <?= $formUser['permissao'] === 'Super Usuário' ? 'selected' : '' ?>>Super Usuário</option>
            <option value="Administrador" <?= $formUser['permissao'] === 'Administrador' ? 'selected' : '' ?>>Administrador</option>
            <option value="Somente leitura" <?= $formUser['permissao'] === 'Somente leitura' ? 'selected' : '' ?>>Somente leitura</option>
          </select>
        </div>
        <div class="field form-grid-wide">
          <label for="user-password"><?= $editingUser ? 'Nova senha' : 'Senha' ?></label>
          <input id="user-password" name="senha" type="password" autocomplete="new-password" <?= $editingUser ? '' : 'required' ?> />
          <?php if ($editingUser): ?>
            <small>Deixe em branco para manter a senha atual.</small>
          <?php endif; ?>
        </div>
      </div>

      <button class="primary-button" type="submit"><?= $editingUser ? 'Salvar alterações' : 'Criar usuário' ?></button>
    </form>
  </article>

  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Usuários</p>
        <h2>Administrar acessos</h2>
      </div>
      <span class="status-pill"><?= count($users) ?> cadastrado<?= count($users) === 1 ? '' : 's' ?></span>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Usuário</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Permissão</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= h($user['usuario']) ?></td>
              <td><?= h($user['nome']) ?></td>
              <td><?= h($user['email']) ?></td>
              <td><span class="permission-pill"><?= h($user['permissao']) ?></span></td>
              <td>
                <div class="table-actions">
                  <a class="table-link" href="index.php?page=usuarios&edit=<?= urlencode($user['usuario']) ?>">Editar</a>
                  <form method="post" action="index.php?page=usuarios" data-confirm-title="Excluir usuário" data-confirm-message="Tem certeza que deseja excluir este usuário? Esta ação não poderá ser desfeita.">
                    <input type="hidden" name="form" value="usuarios" />
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="original_usuario" value="<?= h($user['usuario']) ?>" />
                    <button class="danger-link" type="submit" <?= $user['usuario'] === ($loggedUser['login'] ?? '') ? 'disabled' : '' ?>>Excluir</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>
</section>
