<?php
$assistant = $volunteerPerson['assistente_legal'] ?? null;
$header = static function (): void { ?>
  <header class="volunteer-header">
    <strong>INSTITUTO EURÍPEDES BARSANULFO</strong>
    <span>CNPJ: 49.373.699/0001-24</span>
  </header>
<?php };
$field = static fn (?string $value): string => h($value ?? '');
?>
<main class="proposal-print-shell">
  <div class="print-toolbar">
    <a class="secondary-link" href="index.php?page=relatorio_termo_voluntariado<?= $volunteerPerson ? '&pessoa_id=' . (int) $volunteerPerson['id'] : '' ?>">Voltar</a>
    <?php if ($volunteerPerson): ?>
      <button class="primary-button" type="button" onclick="window.print()">Imprimir / salvar PDF</button>
    <?php endif; ?>
  </div>

  <?php if (!$volunteerPerson): ?>
    <section class="volunteer-page">
      <p class="proposal-empty">Selecione uma pessoa para gerar o termo de voluntariado.</p>
    </section>
  <?php else: ?>
    <section class="volunteer-page">
      <?php $header(); ?>
      <h1>Termo de Adesão ao Serviço Voluntário</h1>
      <h2>Autorização de uso de nome, imagem, voz e interpretação</h2>

      <section class="volunteer-data">
        <h3>Do Voluntário:</h3>
        <div class="volunteer-lines">
          <div class="proposal-line wide"><span>Nome:</span><strong><?= h($volunteerPerson['nome']) ?></strong></div>
          <div class="proposal-line"><span>Data de Nascimento:</span><strong><?= h(formatDateBr($volunteerPerson['data_nascimento'] ?? null)) ?></strong></div>
          <div class="proposal-line wide"><span>Representante Legal (se menor de 18 anos):</span><strong><?= $assistant ? h($assistant['nome']) : '' ?></strong></div>
          <div class="proposal-line"><span>RG:</span><strong><?= $field($volunteerPerson['rg'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>CPF:</span><strong><?= $field($volunteerPerson['cpf'] ?? '') ?></strong></div>
          <div class="proposal-line wide"><span>Endereço:</span><strong><?= $field($volunteerPerson['endereco'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>Bairro:</span><strong><?= $field($volunteerPerson['bairro'] ?? '') ?></strong></div>
          <div class="proposal-line"><span>Cidade/Estado:</span><strong><?= h(formatCityUf($volunteerPerson['cidade'] ?? '', $volunteerPerson['uf'] ?? '')) ?></strong></div>
          <div class="proposal-line"><span>Telefone:</span><strong><?= h(trim(($volunteerPerson['telefone'] ?? '') . ' ' . ($volunteerPerson['celular'] ?? ''))) ?></strong></div>
          <div class="proposal-line wide"><span>E-mail:</span><strong><?= $field($volunteerPerson['email'] ?? '') ?></strong></div>
        </div>
      </section>

      <h3>Do Objeto e das Condições do Serviço Voluntário:</h3>
      <p>1. Constitui-se como objeto do presente termo, a prestação de serviço voluntário a ser desempenhado em favor do IEB - INSTITUTO EURÍPEDES BARSANULFO, organização religiosa, inscrita no CNPJ/MF sob o n.º 49.373.699/0001-24, sediada neste município de Igarapava, SP, na Rua Aristides Waldomiro Nery, n.º 576, bairro Centro, neste ato representada por seu Presidente, conforme Estatuto Social e Ata de Eleição, <?= h($volunteerPerson['nome']) ?>, <?= $field($volunteerPerson['nacionalidade'] ?? '') ?>, <?= $field($volunteerPerson['profissao'] ?? '') ?>, portador da Cédula de Identidade nº <?= $field($volunteerPerson['rg'] ?? '') ?>, emitida por <?= $field($volunteerPerson['orgao_expedidor_rg'] ?? '') ?> e inscrito(a) no CPF/MF sob o nº <?= $field($volunteerPerson['cpf'] ?? '') ?>, residente e domiciliado no município de <?= h(formatCityUf($volunteerPerson['cidade'] ?? '', $volunteerPerson['uf'] ?? '')) ?>, <?= $field($volunteerPerson['cep'] ?? '') ?>, no <?= $field($volunteerPerson['endereco'] ?? '') ?>, bairro <?= $field($volunteerPerson['bairro'] ?? '') ?>, a saber:</p>
      <p>1.1. O VOLUNTÁRIO, de acordo com seu interesse e conveniência, optando previamente por fazer ou não determinado serviço ou serviços, assume o compromisso, nos termos da Lei n.º 9.608/98 e Decreto n.º 7.107/2010, sem qualquer vínculo empregatício, sem remuneração e sem a assunção de direitos e deveres trabalhistas, previdenciários ou afins, uma vez que partilha dos mesmos objetivos dedicados às atividades religiosas, sociais, culturais, educacionais, recreativas e/ou de assistência à pessoa, de acordo estritamente com seus Estatutos Sociais.</p>
      <p>1.2. O VOLUNTÁRIO, no âmbito dos serviços que se propõe e se disponibiliza a executar, deverá observar as normas e horários respectivos, bem como respeitar as vestimentas e condutas condizentes e especiais à natureza das atividades, sendo certo que poderá ser ressarcido por eventuais despesas que, comprovadamente, suporte no desempenho dos serviços, desde que tenham sido expressamente autorizadas pela ENTIDADE, de forma inequívoca.</p>
      <p>1.3. Reconhece o VOLUNTÁRIO que alguns serviços poderão, por suas peculiaridades, ser executados fora das dependências da ENTIDADE, declarando que é detentor das condições necessárias ao desempenho dos serviços a que se compromete e ciente de que, no caso de qualquer dano ou prejuízo, decorrentes de dolo ou culpa, ficará sujeito as consequências que isto representar.</p>
      <h3>Da Vigência e Validade:</h3>
    </section>

    <section class="volunteer-page">
      <?php $header(); ?>
      <p>2. O presente termo é celebrado para que vigore por período INDETERMINADO, a contar de sua adesão.</p>
      <p>2.1. Todavia, qualquer das partes poderá rescindi-lo a qualquer momento, bastante que notifique a outra por qualquer meio inequívoco de comunicação.</p>
      <p>2.2. Em caso de rescisão por parte do VOLUNTÁRIO no mês em que os serviços serão executados, deverá este comunicar sobre sua intenção com 15 (quinze) dias de antecedência.</p>
      <p>2.3. Em caso de óbito do VOLUNTÁRIO o presente termo estará automaticamente rescindido, sem que seja necessário qualquer tipo de notificação.</p>
      <h3>Da Autorização de Uso de Nome, Imagem, Voz e Interpretação:</h3>
      <p>3. Pelo presente instrumento, o VOLUNTÁRIO autoriza, cede e licencia, a título gratuito e universal e em caráter definitivo, irrevogável, irretratável e por prazo indeterminado, em favor da ENTIDADE, e quaisquer entidades ligadas a esta e por ela autorizada, a fixar e utilizar, como melhor lhes aprouver, no Brasil e no exterior, seu nome, sua imagem, sua voz e sua interpretação, fixadas através de método fotográfico, fonográfico e/ou audiovisual quando de sua participação no serviço voluntário objeto deste Termo.</p>
      <p>3.1. A presente cessão é celebrada para que vigore pelo prazo de proteção autoral previsto na Lei n.º 9.610/98, para cada uma das obras/materiais produzidos nas quais o nome, a imagem, a voz e a interpretação do VOLUNTÁRIO vierem a ser fixados.</p>
      <p>3.2. A ENTIDADE terá a titularidade exclusiva dos direitos autorais, patrimoniais e conexos incidentes sobre os serviços que compõem o objeto deste termo, especialmente no que tange à adesão ao serviço voluntário, podendo, livremente, utilizar, fruir, licenciar, ceder e dispor do produto final que contenha qualquer participação do VOLUNTÁRIO, no Brasil e no mundo, em qualquer segmento de mercado, mídia, veículo e modalidade de exibição, transmissão e reprodução.</p>
      <h3>Do Sigilo e da Confidencialidade:</h3>
    </section>

    <section class="volunteer-page">
      <?php $header(); ?>
      <p>4. O VOLUNTÁRIO se compromete a proteger e manter o caráter confidencial e sigiloso de toda informação e/ou documentação que lhe for fornecida, sendo-lhe vedado divulgar seu conteúdo, total e/ou parcialmente, sob pena de vir a responder pelas perdas e danos causados em desfavor da ENTIDADE e/ou a terceiros.</p>
      <p>4.1. A violação das regras de sigilo de confidencialidade implicará na responsabilidade civil e criminal dos que estiverem envolvidos, sem prejuízo das indenizações por perdas e danos apuradas e outras penalidades cabíveis.</p>
      <p>4.2. Ao término do serviço voluntário, o VOLUNTÁRIO se obriga a devolver à ENTIDADE todos e quaisquer documentos, vestimentas, paramentos, dados e materiais a que teve acesso, inclusive todas e quaisquer cópias dos mesmos.</p>
      <h3>Da Lei Geral de Proteção de Dados - LGPD - Lei 13.709/18:</h3>
      <p>5. A ENTIDADE está em processo de adequação à LGPD - Lei nº 13.709, de 14 de agosto de 2018, que dispõe sobre a proteção de dados pessoais.</p>
      <p>5.1. Na qualidade de VOLUNTÁRIO e Titular de dados, o VOLUNTÁRIO está ciente e devidamente informado de que os dados pessoais coletados serão tratados pela ENTIDADE para identificação, emissão de certificado de horas complementares, demais atividades ligadas à sua atividade como VOLUNTÁRIO e cumprimento de obrigações legais ou regulatórias.</p>
      <p>5.2. Na existência de dados pessoais de VOLUNTÁRIO menor de idade, os pais ou responsável legal, desde que devidamente identificados como tais, autorizam a ENTIDADE a tratar essas informações para as mesmas finalidades a que se destinam este documento.</p>
      <p>5.3. Não pode o VOLUNTÁRIO fazer qualquer coleta ou compartilhamento de dados sem autorização expressa da ENTIDADE, sob pena de rescisão imediata do presente termo e das sanções previstas no art. 52, da LGPD.</p>
      <p>5.4. Em sendo necessária e/ou autorizada a coleta de dados ou qualquer outra forma de acesso e tratamento, fica o VOLUNTÁRIO ciente das suas específicas responsabilidades, nos termos da LGPD.</p>
      <p>5.5. A qualquer momento, poderá o VOLUNTÁRIO exercer seus direitos através do e-mail: secretaria@ieb.org.br, sendo autorizada a conservação dos dados nos casos previstos em Lei.</p>
      <h3>Do Foro:</h3>
    </section>

    <section class="volunteer-page">
      <?php $header(); ?>
      <p>6. Fica eleito o Foro da Comarca de Igarapava, Estado de São Paulo, como competente para resolver eventuais litígios decorrentes deste Termo, com renúncia expressa a qualquer outro, por mais privilegiado que seja.</p>
      <p>E por ser verdade, o VOLUNTÁRIO toma conhecido das disposições do presente TERMO DE ADESÃO AO SERVIÇO VOLUNTÁRIO, concordando com a integralidade de seus termos através do preenchimento do campo próprio, para que surta seus jurídicos e legais efeitos.</p>

      <p class="proposal-date">IGARAPAVA/SP, <?= h(proposalLongDate()) ?></p>

      <div class="volunteer-signatures">
        <span><?= h($volunteerPerson['nome']) ?></span>
        <span>Presidente CELCA</span>
        <?php if ($assistant): ?>
          <span>Assinatura do responsável, quando menor<br /><?= h($assistant['nome']) ?></span>
        <?php endif; ?>
      </div>

      <section class="volunteer-witnesses">
        <strong>Testemunhas:</strong>
        <div>
          <span>Nome:</span>
          <span>Nome:</span>
          <span>RG:</span>
          <span>RG:</span>
          <span>CPF:</span>
          <span>CPF:</span>
        </div>
        <p>Observação: o Termo sem assinatura de duas testemunhas não tem validade.</p>
      </section>

      <section class="volunteer-closing">
        <strong>Encerramento:</strong>
        <span>____ / ____ / 20____</span>
        <span>Voluntário: Nome/Assinatura:</span>
        <span>Entidade: Nome/Assinatura:</span>
      </section>
    </section>
  <?php endif; ?>
</main>
