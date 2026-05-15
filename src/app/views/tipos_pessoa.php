<section class="users-layout">
  <?php if ($canManagePersonTypes): ?>
    <article class="panel">
      <div class="panel-heading">
        <div>
          <p class="eyebrow">Cadastros</p>
          <h2><?= $editingPersonType ? 'Editar tipo' : 'Novo tipo' ?></h2>
        </div>
        <?php if ($editingPersonType): ?>
          <a class="secondary-link" href="index.php?page=tipos_pessoa">Novo</a>
        <?php endif; ?>
      </div>

      <form class="user-form" method="post" action="index.php?page=tipos_pessoa">
        <input type="hidden" name="form" value="tipos_pessoa" />
        <input type="hidden" name="action" value="<?= $editingPersonType ? 'update' : 'create' ?>" />
        <input type="hidden" name="id" value="<?= h((string) $formPersonType['id']) ?>" />

        <div class="field">
          <label for="person-type-name">Nome</label>
          <input id="person-type-name" name="nome" type="text" maxlength="50" value="<?= h($formPersonType['nome']) ?>" required />
        </div>

        <button class="primary-button" type="submit"><?= $editingPersonType ? 'Salvar alterações' : 'Criar tipo' ?></button>
      </form>
    </article>
  <?php endif; ?>

  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Tipos de pessoa</p>
        <h2>Classificações cadastradas</h2>
      </div>
      <span class="status-pill"><?= count($personTypes) ?> cadastrado<?= count($personTypes) === 1 ? '' : 's' ?></span>
    </div>

    <div class="table-wrap">
      <table class="data-table compact-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <?php if ($canManagePersonTypes): ?>
              <th>Ações</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($personTypes as $personType): ?>
            <tr>
              <td><?= h((string) $personType['id']) ?></td>
              <td><?= h($personType['nome']) ?></td>
              <?php if ($canManagePersonTypes): ?>
                <td>
                  <div class="table-actions">
                    <a class="table-link" href="index.php?page=tipos_pessoa&edit=<?= (int) $personType['id'] ?>">Editar</a>
                    <form method="post" action="index.php?page=tipos_pessoa" data-confirm-title="Excluir tipo de pessoa" data-confirm-message="Tem certeza que deseja excluir este tipo de pessoa? Esta ação não poderá ser desfeita.">
                      <input type="hidden" name="form" value="tipos_pessoa" />
                      <input type="hidden" name="action" value="delete" />
                      <input type="hidden" name="id" value="<?= h((string) $personType['id']) ?>" />
                      <button class="danger-link" type="submit">Excluir</button>
                    </form>
                  </div>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>
</section>
