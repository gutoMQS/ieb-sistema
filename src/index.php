<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/actions/auth.php';
require __DIR__ . '/app/actions/dashboard.php';
require __DIR__ . '/app/actions/usuarios.php';
require __DIR__ . '/app/actions/tipos_pessoa.php';
require __DIR__ . '/app/actions/atividades.php';
require __DIR__ . '/app/actions/pessoas.php';
require __DIR__ . '/app/actions/relatorios.php';

$loginError = '';
$authMessage = '';
$resetError = '';

if (isset($_GET['logout'])) {
    logout();
}

$page = (string) ($_GET['page'] ?? 'dashboard');
$loggedUser = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$loggedUser && ($_POST['form'] ?? '') === 'forgot_password') {
    $authMessage = handleForgotPassword();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$loggedUser && ($_POST['form'] ?? '') === 'reset_password') {
    $resetError = handleResetPassword((string) ($_GET['token'] ?? ''));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$loggedUser && ($_POST['form'] ?? '') === '') {
    $loginError = handleLogin();
}

$loggedUser = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $loggedUser && ($_POST['form'] ?? '') === 'alterar_senha') {
    handleChangeOwnPassword($loggedUser);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $loggedUser && ($_POST['form'] ?? '') === 'usuarios') {
    handleUserForm($loggedUser);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $loggedUser && ($_POST['form'] ?? '') === 'tipos_pessoa') {
    handlePersonTypeForm($loggedUser);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $loggedUser && ($_POST['form'] ?? '') === 'atividades') {
    handleActivityForm($loggedUser);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $loggedUser && ($_POST['form'] ?? '') === 'pessoas') {
    handlePersonForm($loggedUser);
}

$loggedUser = currentUser();
$canManagePeople = canManagePeople($loggedUser);
$canManageActivities = canManageActivities($loggedUser);
$canViewPersonTypes = canViewPersonTypes($loggedUser);
$canManagePersonTypes = canManagePersonTypes($loggedUser);
$canManageUsers = canManageUsers($loggedUser);
$canViewReports = canViewReports($loggedUser);

if ($loggedUser && $page === 'usuarios') {
    requireAccess($canManageUsers);
}

if ($loggedUser && $page === 'tipos_pessoa') {
    requireAccess($canViewPersonTypes);
}

if ($loggedUser && $page === 'atividades') {
    requireAccess($canManageActivities);
}

if ($loggedUser && $page === 'pessoas') {
    requireAccess(canViewPeople($loggedUser));
}

if ($loggedUser && in_array($page, ['relatorio_pessoas', 'relatorio_pessoas_imprimir', 'relatorio_proposta_associado', 'relatorio_proposta_associado_imprimir', 'relatorio_termo_voluntariado', 'relatorio_termo_voluntariado_imprimir'], true)) {
    requireAccess($canViewReports);
}

$flash = consumeFlash();
$userName = $loggedUser['nome'] ?? 'Usuário';
$userInitials = initials($userName);
$viewFile = __DIR__ . '/app/views/dashboard.php';

if ($loggedUser && $page === 'dashboard') {
    $activePeopleCount = dashboardActivePeopleCount();
    $inactivePeopleCount = dashboardInactivePeopleCount();
    $studentActivityRows = dashboardStudentActivityDistribution();
    $studentActivitySegments = pieSegments($studentActivityRows);
    $studentActivityTotal = array_sum(array_map(static fn (array $row): int => (int) $row['total'], $studentActivityRows));
}

if ($loggedUser && $page === 'usuarios') {
    $users = listUsers();
    $editingUser = isset($_GET['edit']) ? findUser((string) $_GET['edit']) : null;
    $formUser = $editingUser ?: ['usuario' => '', 'nome' => '', 'email' => '', 'permissao' => 'Somente leitura'];
    $viewFile = __DIR__ . '/app/views/usuarios.php';
}

if ($loggedUser && $page === 'tipos_pessoa') {
    $personTypes = listPersonTypes();
    $editingPersonType = $canManagePersonTypes && isset($_GET['edit']) ? findPersonType((int) $_GET['edit']) : null;
    $formPersonType = $editingPersonType ?: ['id' => '', 'nome' => ''];
    $viewFile = __DIR__ . '/app/views/tipos_pessoa.php';
}

if ($loggedUser && $page === 'atividades') {
    $activities = listActivities();
    $editingActivity = isset($_GET['edit']) ? findActivity((int) $_GET['edit']) : null;
    $formActivity = $editingActivity ?: ['id' => '', 'nome' => ''];
    $viewFile = __DIR__ . '/app/views/atividades.php';
}

if ($loggedUser && $page === 'pessoas') {
    $people = listPeople();
    $viewingPerson = isset($_GET['view']) ? findPerson((int) $_GET['view']) : null;
    $editingPerson = $canManagePeople && isset($_GET['edit']) ? findPerson((int) $_GET['edit']) : null;
    $formPerson = $editingPerson ?: emptyPerson();
    $viewPerson = $viewingPerson;
    $personTypeOptions = listPersonTypes();
    $activityOptions = listActivities();
    $personLookup = listPeopleLookup(isset($formPerson['id']) ? (int) $formPerson['id'] : null);
    $viewFile = __DIR__ . '/app/views/pessoas.php';
}

if ($loggedUser && in_array($page, ['relatorio_pessoas', 'relatorio_pessoas_imprimir'], true)) {
    $reportPeopleFilters = reportPeopleFiltersFromQuery($_GET);
    $reportPeopleRows = listPeopleReport($reportPeopleFilters);
    $reportPeoplePrintQuery = reportPeoplePrintQuery($reportPeopleFilters);
    $reportPeopleHasFilters = reportPeopleHasFilters($reportPeopleFilters);
    $personTypeOptions = listPersonTypes();
    $activityOptions = listActivities();
    $viewFile = __DIR__ . '/app/views/relatorio_pessoas.php';
}

if ($loggedUser && in_array($page, ['relatorio_proposta_associado', 'relatorio_proposta_associado_imprimir'], true)) {
    $proposalPeople = listProposalPeopleLookup();
    $proposalPersonId = intOrNull($_GET['pessoa_id'] ?? null);
    $proposalPerson = $proposalPersonId !== null ? findProposalPerson($proposalPersonId) : null;
    $proposalNumber = trim((string) ($_GET['numero'] ?? ''));
    $proposalPrintQuery = proposalPrintQuery($proposalPerson);
    $viewFile = __DIR__ . '/app/views/relatorio_proposta_associado.php';
}

if ($loggedUser && in_array($page, ['relatorio_termo_voluntariado', 'relatorio_termo_voluntariado_imprimir'], true)) {
    $volunteerPeople = listProposalPeopleLookup();
    $volunteerPersonId = intOrNull($_GET['pessoa_id'] ?? null);
    $volunteerPerson = $volunteerPersonId !== null ? findProposalPerson($volunteerPersonId) : null;
    $volunteerPrintQuery = personDocumentPrintQuery($volunteerPerson, 'relatorio_termo_voluntariado_imprimir');
    $viewFile = __DIR__ . '/app/views/relatorio_termo_voluntariado.php';
}

$resetToken = (string) ($_GET['token'] ?? '');
$resetTokenValid = !$loggedUser && $page === 'redefinir_senha' && findValidPasswordReset($resetToken) !== null;
?>
<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>IEB | Sistema Administrativo</title>
    <link rel="stylesheet" href="styles.css?v=<?= filemtime(__DIR__ . '/styles.css') ?>" />
  </head>
  <body>
    <?php
    if (!$loggedUser && $page === 'esqueci_senha') {
        require __DIR__ . '/app/views/forgot_password.php';
    } elseif (!$loggedUser && $page === 'redefinir_senha') {
        require __DIR__ . '/app/views/reset_password.php';
    } elseif (!$loggedUser) {
        require __DIR__ . '/app/views/login.php';
    } elseif ($page === 'relatorio_pessoas_imprimir') {
        require __DIR__ . '/app/views/relatorio_pessoas_print.php';
    } elseif ($page === 'relatorio_proposta_associado_imprimir') {
        require __DIR__ . '/app/views/relatorio_proposta_associado_print.php';
    } elseif ($page === 'relatorio_termo_voluntariado_imprimir') {
        require __DIR__ . '/app/views/relatorio_termo_voluntariado_print.php';
    } else {
        require __DIR__ . '/app/views/layout.php';
    }
    ?>
    <script src="app.js?v=<?= filemtime(__DIR__ . '/app.js') ?>"></script>
  </body>
</html>
