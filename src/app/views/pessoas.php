<section class="people-layout">
  <?php if ($canManagePeople): ?>
    <article class="panel">
      <div class="panel-heading">
        <div>
          <p class="eyebrow">Cadastros</p>
          <h2><?= $editingPerson ? 'Editar pessoa' : 'Nova pessoa' ?></h2>
        </div>
        <?php if ($editingPerson): ?>
          <a class="secondary-link" href="index.php?page=pessoas">Novo</a>
        <?php endif; ?>
      </div>

      <form class="user-form" method="post" action="index.php?page=pessoas">
        <input type="hidden" name="form" value="pessoas" />
        <input type="hidden" name="action" value="<?= $editingPerson ? 'update' : 'create' ?>" />
        <input type="hidden" name="id" value="<?= h((string) $formPerson['id']) ?>" />

        <div class="form-section">
          <h3>Dados principais</h3>
          <div class="form-grid">
            <div class="field">
              <label for="person-name">Nome</label>
              <input id="person-name" name="nome" type="text" maxlength="150" value="<?= h($formPerson['nome']) ?>" required />
            </div>
            <div class="field">
              <label for="person-type">Tipo de pessoa</label>
              <select id="person-type" name="tipo_id">
                <option value="">Selecione</option>
                <?php foreach ($personTypeOptions as $type): ?>
                  <option value="<?= (int) $type['id'] ?>" <?= (int) $formPerson['tipo_id'] === (int) $type['id'] ? 'selected' : '' ?>><?= h($type['nome']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field">
              <label for="person-birth">Data de nascimento</label>
              <input id="person-birth" name="data_nascimento" type="date" value="<?= h($formPerson['data_nascimento']) ?>" />
            </div>
            <label class="toggle-row">
              <input type="checkbox" name="ativo" value="1" <?= (int) $formPerson['ativo'] === 1 ? 'checked' : '' ?> />
              <span>Cadastro ativo</span>
            </label>
            <div class="field form-grid-wide">
              <label for="person-filiacao">Filiação</label>
              <input id="person-filiacao" name="filiacao" type="text" maxlength="150" value="<?= h($formPerson['filiacao']) ?>" />
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3>Documentos e contato</h3>
          <div class="form-grid">
            <div class="field">
              <label for="person-rg">RG</label>
              <input id="person-rg" name="rg" type="text" maxlength="30" value="<?= h($formPerson['rg']) ?>" />
            </div>
            <div class="field">
              <label for="person-rg-issuer">Órgão expedidor</label>
              <input id="person-rg-issuer" name="orgao_expedidor_rg" type="text" maxlength="30" value="<?= h($formPerson['orgao_expedidor_rg'] ?? '') ?>" />
            </div>
            <div class="field">
              <label for="person-cpf">CPF</label>
              <input id="person-cpf" name="cpf" type="text" maxlength="14" inputmode="numeric" placeholder="000.000.000-00" data-mask="cpf" value="<?= h($formPerson['cpf']) ?>" />
            </div>
            <div class="field">
              <label for="person-phone">Telefone</label>
              <input id="person-phone" name="telefone" type="tel" maxlength="14" inputmode="tel" placeholder="(00) 0000-0000" data-mask="phone" value="<?= h($formPerson['telefone']) ?>" />
            </div>
            <div class="field">
              <label for="person-mobile">Celular</label>
              <input id="person-mobile" name="celular" type="tel" maxlength="15" inputmode="tel" placeholder="(00) 00000-0000" data-mask="phone" value="<?= h($formPerson['celular']) ?>" />
            </div>
            <div class="field form-grid-wide">
              <label for="person-email">Email</label>
              <input id="person-email" name="email" type="email" maxlength="150" value="<?= h($formPerson['email']) ?>" />
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3>Informações pessoais</h3>
          <div class="form-grid">
            <div class="field">
              <label for="person-nationality">Nacionalidade</label>
              <input id="person-nationality" name="nacionalidade" type="text" maxlength="80" value="<?= h($formPerson['nacionalidade']) ?>" />
            </div>
            <div class="field">
              <label for="person-marital-status">Estado civil</label>
              <select id="person-marital-status" name="estado_civil">
                <option value="">Selecione</option>
                <?php foreach (maritalStatusOptions() as $statusOption): ?>
                  <option value="<?= h($statusOption) ?>" <?= $formPerson['estado_civil'] === $statusOption ? 'selected' : '' ?>><?= h($statusOption) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field form-grid-wide">
              <label for="person-job">Profissão</label>
              <input id="person-job" name="profissao" type="text" maxlength="100" value="<?= h($formPerson['profissao']) ?>" />
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3>Endereço</h3>
          <div class="form-grid">
            <div class="field form-grid-wide">
              <label for="person-address">Endereço</label>
              <input id="person-address" name="endereco" type="text" maxlength="180" value="<?= h($formPerson['endereco']) ?>" />
            </div>
            <div class="field">
              <label for="person-neighborhood">Bairro</label>
              <input id="person-neighborhood" name="bairro" type="text" maxlength="100" value="<?= h($formPerson['bairro']) ?>" />
            </div>
            <div class="field">
              <label for="person-zip">CEP</label>
              <input id="person-zip" name="cep" type="text" maxlength="9" inputmode="numeric" placeholder="00000-000" data-mask="cep" value="<?= h($formPerson['cep']) ?>" />
            </div>
            <div class="field">
              <label for="person-city">Cidade</label>
              <input id="person-city" name="cidade" type="text" maxlength="100" value="<?= h($formPerson['cidade']) ?>" />
            </div>
            <div class="field">
              <label for="person-state">UF</label>
              <input id="person-state" name="uf" type="text" maxlength="2" value="<?= h($formPerson['uf']) ?>" />
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3>Assistente legal</h3>
          <div class="form-grid">
            <div class="field">
              <label for="person-guardian">Assistente legal</label>
              <select id="person-guardian" name="assistente_legal_id">
                <option value="">Nenhum</option>
                <?php foreach ($personLookup as $personOption): ?>
                  <option value="<?= (int) $personOption['id'] ?>" <?= (int) $formPerson['assistente_legal_id'] === (int) $personOption['id'] ? 'selected' : '' ?>><?= h($personOption['nome']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field">
              <label for="person-bond">Vínculo</label>
              <input id="person-bond" name="vinculo" type="text" maxlength="100" value="<?= h($formPerson['vinculo']) ?>" />
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3>Atividades</h3>
          <div class="checkbox-list">
            <?php foreach ($activityOptions as $activity): ?>
              <label class="checkbox-card">
                <input type="checkbox" name="atividades[]" value="<?= (int) $activity['id'] ?>" <?= in_array((int) $activity['id'], array_map('intval', (array) $formPerson['atividades']), true) ? 'checked' : '' ?> />
                <span><?= h($activity['nome']) ?></span>
              </label>
            <?php endforeach; ?>
            <?php if (count($activityOptions) === 0): ?>
              <p class="empty-note">Nenhuma atividade cadastrada.</p>
            <?php endif; ?>
          </div>
        </div>

        <button class="primary-button" type="submit"><?= $editingPerson ? 'Salvar alterações' : 'Criar pessoa' ?></button>
      </form>
    </article>
  <?php elseif ($viewPerson): ?>
    <article class="panel">
      <div class="panel-heading">
        <div>
          <p class="eyebrow">Consulta</p>
          <h2><?= h($viewPerson['nome']) ?></h2>
        </div>
        <a class="secondary-link" href="index.php?page=pessoas">Voltar</a>
      </div>

      <div class="form-section">
        <h3>Dados principais</h3>
        <div class="form-grid">
          <div class="field"><label>Nome</label><input type="text" value="<?= h($viewPerson['nome']) ?>" disabled /></div>
          <div class="field"><label>CPF</label><input type="text" value="<?= h($viewPerson['cpf'] ?? '') ?>" disabled /></div>
          <div class="field"><label>Email</label><input type="text" value="<?= h($viewPerson['email'] ?? '') ?>" disabled /></div>
          <div class="field"><label>Celular</label><input type="text" value="<?= h($viewPerson['celular'] ?? '') ?>" disabled /></div>
          <div class="field"><label>Estado civil</label><input type="text" value="<?= h($viewPerson['estado_civil'] ?? '') ?>" disabled /></div>
          <div class="field"><label>Status</label><input type="text" value="<?= (int) $viewPerson['ativo'] === 1 ? 'Ativo' : 'Inativo' ?>" disabled /></div>
          <div class="field form-grid-wide"><label>Endereço</label><input type="text" value="<?= h(trim(($viewPerson['endereco'] ?? '') . ' ' . ($viewPerson['bairro'] ?? '') . ' ' . ($viewPerson['cidade'] ?? '') . ' ' . ($viewPerson['uf'] ?? ''))) ?>" disabled /></div>
        </div>
      </div>
    </article>
  <?php endif; ?>

  <article class="panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Pessoas</p>
        <h2>Pessoas cadastradas</h2>
      </div>
      <span class="status-pill"><?= count($people) ?> cadastrada<?= count($people) === 1 ? '' : 's' ?></span>
    </div>

    <div class="table-wrap">
      <table class="data-table people-table">
        <thead>
          <tr>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Contato</th>
            <th>Status</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($people as $person): ?>
            <tr>
              <td><?= h($person['nome']) ?></td>
              <td><?= h($person['tipo_nome'] ?? '') ?></td>
              <td>
                <span><?= h($person['email'] ?? '') ?></span>
                <?php if (!empty($person['celular'])): ?>
                  <small><?= h($person['celular']) ?></small>
                <?php endif; ?>
              </td>
              <td><span class="permission-pill"><?= (int) $person['ativo'] === 1 ? 'Ativo' : 'Inativo' ?></span></td>
              <td>
                <div class="table-actions">
                  <?php if ($canManagePeople): ?>
                    <a class="table-link" href="index.php?page=pessoas&edit=<?= (int) $person['id'] ?>">Editar</a>
                    <form method="post" action="index.php?page=pessoas" data-confirm-title="Excluir pessoa" data-confirm-message="Tem certeza que deseja excluir esta pessoa? Esta ação não poderá ser desfeita.">
                      <input type="hidden" name="form" value="pessoas" />
                      <input type="hidden" name="action" value="delete" />
                      <input type="hidden" name="id" value="<?= (int) $person['id'] ?>" />
                      <button class="danger-link" type="submit">Excluir</button>
                    </form>
                  <?php else: ?>
                    <a class="table-link" href="index.php?page=pessoas&view=<?= (int) $person['id'] ?>">Ver</a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>
</section>
