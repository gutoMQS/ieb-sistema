<aside class="sidebar" aria-label="Menu principal">
  <div class="brand">
    <img src="img/nova-logo.png" alt="Instituto Eurípedes Barsanulfo" />
    <div>
      <strong>IEB</strong>
      <span>Administração</span>
    </div>
  </div>

  <nav class="nav-groups">
    <section aria-labelledby="principal-title">
      <h2 id="principal-title">Principal</h2>
      <a class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>" href="index.php">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5" /><path d="M5 10v10h14V10" /><path d="M9 20v-6h6v6" /></svg>
        Início
      </a>
    </section>

    <?php if (canViewPeople($loggedUser)): ?>
      <section aria-labelledby="cadastros-title">
        <h2 id="cadastros-title">Cadastros</h2>
        <a class="nav-link <?= $page === 'pessoas' ? 'active' : '' ?>" href="index.php?page=pessoas">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-8 0v2" /><circle cx="12" cy="7" r="4" /><path d="M20 8v6" /><path d="M23 11h-6" /></svg>
          Pessoas
        </a>
      </section>
    <?php endif; ?>

    <?php if ($canManageActivities || $canViewPersonTypes): ?>
      <section aria-labelledby="configuracoes-title">
        <h2 id="configuracoes-title">Configurações</h2>
        <?php if ($canViewPersonTypes): ?>
          <a class="nav-link <?= $page === 'tipos_pessoa' ? 'active' : '' ?>" href="index.php?page=tipos_pessoa">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16" /><path d="M4 12h10" /><path d="M4 17h7" /><path d="M17 14v6" /><path d="M20 17h-6" /></svg>
            Tipos de Pessoa
          </a>
        <?php endif; ?>
        <?php if ($canManageActivities): ?>
          <a class="nav-link <?= $page === 'atividades' ? 'active' : '' ?>" href="index.php?page=atividades">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h13" /><path d="M8 12h13" /><path d="M8 18h13" /><path d="M3 6h.01" /><path d="M3 12h.01" /><path d="M3 18h.01" /></svg>
            Atividades
          </a>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <?php if ($canViewReports): ?>
      <section aria-labelledby="relatorios-title">
        <h2 id="relatorios-title">Relatórios</h2>
        <a class="nav-link <?= $page === 'relatorio_pessoas' ? 'active' : '' ?>" href="index.php?page=relatorio_pessoas">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18" /><path d="M7 15l4-4 3 3 5-7" /></svg>
          Pessoas
        </a>
        <a class="nav-link <?= $page === 'relatorio_proposta_associado' ? 'active' : '' ?>" href="index.php?page=relatorio_proposta_associado">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3v4a2 2 0 0 0 2 2h4" /><path d="M5 3h9l6 6v12H5z" /><path d="M9 14h6" /><path d="M9 18h4" /></svg>
          Proposta de Admissão
        </a>
        <a class="nav-link <?= $page === 'relatorio_termo_voluntariado' ? 'active' : '' ?>" href="index.php?page=relatorio_termo_voluntariado">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z" /><path d="M14 2v5h5" /><path d="M8 13h8" /><path d="M8 17h6" /></svg>
          Termo de Voluntariado
        </a>
      </section>
    <?php endif; ?>

    <?php if ($canManageUsers): ?>
      <section aria-labelledby="seguranca-title">
        <h2 id="seguranca-title">Segurança</h2>
        <a class="nav-link <?= $page === 'usuarios' ? 'active' : '' ?>" href="index.php?page=usuarios">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 21a6 6 0 0 0-12 0" /><circle cx="12" cy="7" r="4" /><path d="M19 8v6" /><path d="M22 11h-6" /></svg>
          Usuários
        </a>
      </section>
    <?php endif; ?>
  </nav>

  <a class="logout-button" href="index.php?logout=1">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><path d="M16 17l5-5-5-5" /><path d="M21 12H9" /></svg>
    Sair
  </a>
</aside>
