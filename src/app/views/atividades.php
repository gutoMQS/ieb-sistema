<section class="users-layout">
  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Cadastros</p>
        <h2><?= $editingActivity ? 'Editar atividade' : 'Nova atividade' ?></h2>
      </div>
      <?php if ($editingActivity): ?>
        <a class="secondary-link" href="index.php?page=atividades">Novo</a>
      <?php endif; ?>
    </div>

    <form class="user-form" method="post" action="index.php?page=atividades">
      <input type="hidden" name="form" value="atividades" />
      <input type="hidden" name="action" value="<?= $editingActivity ? 'update' : 'create' ?>" />
      <input type="hidden" name="id" value="<?= h((string) $formActivity['id']) ?>" />

      <div class="field">
        <label for="activity-name">Nome</label>
        <input id="activity-name" name="nome" type="text" maxlength="150" value="<?= h($formActivity['nome']) ?>" required />
      </div>

      <button class="primary-button" type="submit"><?= $editingActivity ? 'Salvar alterações' : 'Criar atividade' ?></button>
    </form>
  </article>

  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Atividades</p>
        <h2>Atividades cadastradas</h2>
      </div>
      <span class="status-pill"><?= count($activities) ?> cadastrada<?= count($activities) === 1 ? '' : 's' ?></span>
    </div>

    <div class="table-wrap">
      <table class="data-table compact-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($activities as $activity): ?>
            <tr>
              <td><?= h((string) $activity['id']) ?></td>
              <td><?= h($activity['nome']) ?></td>
              <td>
                <div class="table-actions">
                  <a class="table-link" href="index.php?page=atividades&edit=<?= (int) $activity['id'] ?>">Editar</a>
                  <form method="post" action="index.php?page=atividades" data-confirm-title="Excluir atividade" data-confirm-message="Tem certeza que deseja excluir esta atividade? Esta ação não poderá ser desfeita.">
                    <input type="hidden" name="form" value="atividades" />
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="id" value="<?= h((string) $activity['id']) ?>" />
                    <button class="danger-link" type="submit">Excluir</button>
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
