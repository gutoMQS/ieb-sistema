<?php
$assistant = $proposalPerson['assistente_legal'] ?? null;
?>
<main class="proposal-print-shell">
  <div class="print-toolbar">
    <a class="secondary-link" href="index.php?page=relatorio_proposta_associado<?= $proposalPerson ? '&pessoa_id=' . (int) $proposalPerson['id'] . '&numero=' . urlencode($proposalNumber) : '' ?>">Voltar</a>
    <?php if ($proposalPerson): ?>
      <button class="primary-button" type="button" onclick="window.print()">Imprimir / salvar PDF</button>
    <?php endif; ?>
  </div>

  <?php if (!$proposalPerson): ?>
    <section class="proposal-page">
      <p class="proposal-empty">Selecione uma pessoa para gerar a proposta de admissão.</p>
    </section>
  <?php else: ?>
    <section class="proposal-page">
      <header class="proposal-header">
        <img src="img/nova-logo.png" alt="Instituto Eurípedes Barsanulfo" />
        <div>
          <strong>Instituto Eurípedes Barsanulfo - IEB</strong>
          <span>Rua Aristides Waldomiro Nery nº 576 - Centro - 14.542-304 - Igarapava/SP</span>
          <span>CNPJ nº 49.373.699/0001-24</span>
        </div>
      </header>

      <h1>Proposta de Admissão de Associado nº <?= h($proposalNumber !== '' ? $proposalNumber : '___') ?></h1>

      <section class="proposal-section">
        <h2>Dados do Proponente</h2>
        <div class="proposal-lines">
          <div class="proposal-line wide"><span>Nome:</span><strong><?= h($proposalPerson['nome']) ?></strong></div>
          <div class="proposal-line wide"><span>Filiação:</span><strong><?= h($proposalPerson['filiacao'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>D. Nacto:</span><strong><?= h(formatDateBr($proposalPerson['data_nascimento'] ?? null)) ?></strong></div>
          <div class="proposal-line"><span>RG:</span><strong><?= h($proposalPerson['rg'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>CPF:</span><strong><?= h($proposalPerson['cpf'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>Nacionalidade:</span><strong><?= h($proposalPerson['nacionalidade'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>Est. Civil:</span><strong><?= h($proposalPerson['estado_civil'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>Profissão:</span><strong><?= h($proposalPerson['profissao'] ?? '') ?></strong></div>
          <div class="proposal-line wide"><span>Endereço:</span><strong><?= h($proposalPerson['endereco'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>Bairro:</span><strong><?= h($proposalPerson['bairro'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>CEP:</span><strong><?= h($proposalPerson['cep'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>Cidade/UF:</span><strong><?= h(formatCityUf($proposalPerson['cidade'] ?? '', $proposalPerson['uf'] ?? '')) ?></strong></div>
          <div class="proposal-line"><span>Tel:</span><strong><?= h($proposalPerson['telefone'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>Tel:</span><strong><?= h($proposalPerson['celular'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>E-mail:</span><strong><?= h($proposalPerson['email'] ?? '') ?></strong></div>
        </div>
      </section>

      <?php if ($assistant): ?>
        <section class="proposal-section">
          <h2>Qualificação do Assistente Legal</h2>
          <div class="proposal-lines">
            <div class="proposal-line wide"><span>Nome:</span><strong><?= h($assistant['nome']) ?></strong></div>
            <div class="proposal-line"><span>Vínculo:</span><strong><?= h($proposalPerson['vinculo'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>RG:</span><strong><?= h($assistant['rg'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>CPF:</span><strong><?= h($assistant['cpf'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>Nacionalidade:</span><strong><?= h($assistant['nacionalidade'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>Est. Civil:</span><strong><?= h($assistant['estado_civil'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>Profissão:</span><strong><?= h($assistant['profissao'] ?? '') ?></strong></div>
            <div class="proposal-line wide"><span>Endereço:</span><strong><?= h($assistant['endereco'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>Bairro:</span><strong><?= h($assistant['bairro'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>CEP:</span><strong><?= h($assistant['cep'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>Cidade/UF:</span><strong><?= h(formatCityUf($assistant['cidade'] ?? '', $assistant['uf'] ?? '')) ?></strong></div>
            <div class="proposal-line"><span>Tel:</span><strong><?= h($assistant['telefone'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>Tel:</span><strong><?= h($assistant['celular'] ?? '') ?></strong></div>
            <div class="proposal-line"><span>E-mail:</span><strong><?= h($assistant['email'] ?? '') ?></strong></div>
          </div>
        </section>
      <?php endif; ?>

      <p class="proposal-declaration">Declaro(amos), sob as penas da lei, que as informações acima são verdadeiras.</p>
      <p class="proposal-date">Igarapava/SP, <?= h(proposalLongDate()) ?>.</p>

      <div class="proposal-signatures">
        <span>Proponente</span>
        <?php if ($assistant): ?>
          <span>Assistente Legal</span>
        <?php endif; ?>
      </div>

      <section class="proposal-approval">
        <strong>Proposta de Admissão</strong>
        <label><span></span> Aprovada</label>
        <label><span></span> Reprovada</label>
        <em>____/____/____</em>
        <small>Presidente</small>
      </section>
    </section>
  <?php endif; ?>
</main>
