<section class="report-layout">
  <article class="panel proposal-selector-panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Relatórios</p>
        <h2>Proposta de Admissão de Associado IEB</h2>
      </div>
      <?php if ($proposalPerson): ?>
        <a class="secondary-link" href="index.php?<?= h($proposalPrintQuery) ?>" target="_blank" rel="noopener">Imprimir documento</a>
      <?php endif; ?>
    </div>

    <form class="user-form" method="get" action="index.php">
      <input type="hidden" name="page" value="relatorio_proposta_associado" />
      <input id="proposal-person-id" type="hidden" name="pessoa_id" value="<?= h((string) ($proposalPerson['id'] ?? '')) ?>" />

      <div class="lookup-selected">
        <div>
          <span>Pessoa selecionada</span>
          <strong id="proposal-person-label"><?= $proposalPerson ? h($proposalPerson['nome']) : 'Nenhuma pessoa selecionada' ?></strong>
          <?php if ($proposalPerson && !empty($proposalPerson['cpf'])): ?>
            <small id="proposal-person-document"><?= h($proposalPerson['cpf']) ?></small>
          <?php else: ?>
            <small id="proposal-person-document">Busque por nome ou CPF para escolher o proponente.</small>
          <?php endif; ?>
        </div>
        <button class="secondary-button" type="button" data-open-lookup>Buscar pessoa</button>
      </div>

      <div class="field proposal-number-field">
        <label for="proposal-number">Nº da proposta</label>
        <input id="proposal-number" name="numero" type="text" maxlength="30" value="<?= h($proposalNumber) ?>" placeholder="Informe o número" />
      </div>

      <div class="report-actions">
        <button class="primary-button" type="submit">Carregar dados</button>
        <a class="secondary-button text-button" href="index.php?page=relatorio_proposta_associado">Limpar</a>
      </div>
    </form>
  </article>

  <?php if ($proposalPerson): ?>
    <article class="panel">
      <div class="panel-heading">
        <div>
          <p class="eyebrow">Prévia dos dados</p>
          <h2><?= h($proposalPerson['nome']) ?></h2>
        </div>
        <span class="status-pill"><?= $proposalPerson['assistente_legal'] ? 'Com assistente legal' : 'Sem assistente legal' ?></span>
      </div>

      <div class="proposal-preview-grid">
        <span><strong>CPF</strong><?= h($proposalPerson['cpf'] ?? '') ?></span>
        <span><strong>RG</strong><?= h($proposalPerson['rg'] ?? '') ?></span>
        <span><strong>Nascimento</strong><?= h(formatDateBr($proposalPerson['data_nascimento'] ?? null)) ?></span>
        <span><strong>Email</strong><?= h($proposalPerson['email'] ?? '') ?></span>
      </div>
    </article>
  <?php endif; ?>
</section>

<dialog class="lookup-dialog" id="proposal-lookup-dialog" aria-labelledby="proposal-lookup-title">
  <form method="dialog" class="lookup-dialog-panel">
    <div class="panel-heading">
      <div>
        <p class="eyebrow">Lookup</p>
        <h2 id="proposal-lookup-title">Selecionar pessoa</h2>
      </div>
      <button class="secondary-button" value="cancel" type="submit">Fechar</button>
    </div>

    <div class="field">
      <label for="proposal-lookup-search">Buscar por nome ou CPF</label>
      <input id="proposal-lookup-search" type="search" placeholder="Digite para filtrar" autocomplete="off" data-lookup-search />
    </div>

    <div class="lookup-results" data-lookup-results>
      <?php foreach ($proposalPeople as $person): ?>
        <button
          class="lookup-result"
          type="button"
          data-lookup-option
          data-person-id="<?= (int) $person['id'] ?>"
          data-person-name="<?= h($person['nome']) ?>"
          data-person-document="<?= h($person['cpf'] ?? '') ?>"
          data-search-text="<?= h(mb_strtolower(($person['nome'] ?? '') . ' ' . ($person['cpf'] ?? ''))) ?>"
        >
          <strong><?= h($person['nome']) ?></strong>
          <span><?= h($person['cpf'] ?? 'CPF não informado') ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </form>
</dialog>
