<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$values = [
    'project' => '',
    'priority' => 'medium',
    'title' => '',
    'desc' => '',
    'status' => 'new',
    'assignee' => 'eng',
    'estimate' => '',
    'spent' => '',
    'billing' => 'included'
];

$projects = [
    'backoffice' => 'Back-office',
    'site-vitrine' => 'Site vitrine',
    'api' => 'API / Intégrations'
];

$assignees = [
    'eng' => 'Ingénieur Team',
    'support' => 'Support Team',
    'design' => 'Design Team'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? $value);
    }

    $statusMap = [
        'new' => ['class' => 'open', 'label' => 'Open'],
        'progress' => ['class' => 'progress', 'label' => 'In progress'],
        'waiting' => ['class' => 'open', 'label' => 'Open'],
        'done' => ['class' => 'resolved', 'label' => 'Resolved'],
        'to-validate' => ['class' => 'progress', 'label' => 'In progress'],
        'validated' => ['class' => 'resolved', 'label' => 'Resolved'],
        'refused' => ['class' => 'closed', 'label' => 'Closed']
    ];

    $priorityMap = [
        'high' => ['class' => 'high', 'label' => 'High'],
        'medium' => ['class' => 'med', 'label' => 'Medium'],
        'low' => ['class' => 'low', 'label' => 'Low']
    ];

    $billingMap = [
        'included' => 'Inclus',
        'billable' => 'Facturable'
    ];

    $projectLabel = $projects[$values['project']] ?? 'Back-office';

    $params = [
        'created_ticket' => 1,
        'ticket_id' => 'ACC' . str_pad((string) random_int(10, 999), 5, '0', STR_PAD_LEFT),
        'project' => $projectLabel,
        'priority_class' => $priorityMap[$values['priority']]['class'] ?? 'med',
        'priority_label' => $priorityMap[$values['priority']]['label'] ?? 'Medium',
        'title' => $values['title'],
        'desc' => $values['desc'],
        'status_class' => $statusMap[$values['status']]['class'] ?? 'open',
        'status_label' => $statusMap[$values['status']]['label'] ?? 'Open',
        'assignee' => $assignees[$values['assignee']] ?? 'Ingénieur Team',
        'estimate' => $values['estimate'],
        'spent' => $values['spent'] === '' ? '0' : $values['spent'],
        'billing' => $billingMap[$values['billing']] ?? 'Inclus',
        'created' => date('d M Y'),
        'updated' => date('d M Y')
    ];

    header('Location: Liste_des_tickets.php?' . http_build_query($params));
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Créer un ticket — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
  <script src="ticket-form.js" defer></script>

</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Créer un ticket</h1>
      <a class="bouton_deconnexion" href="Page_de_connexion.php">Déconnexion</a>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <nav class="sidebar_nav" aria-label="Navigation principale">
        <a href="Tableau_de_bord.php">Tableau de bord</a>
        <a href="Liste_des_projets.php">Projets</a>
        <a href="Creation_projet.php">Créer un projet</a>
        <a href="Detail_projet.php">Détail projet</a>
        <a href="Edition_projet.php">Éditer projet</a>
        <a href="Liste_des_tickets.php">Tickets</a>
        <a href="Formulaire_de_création_de_ticket.php" aria-current="page">Créer un ticket</a>
        <a href="Profil_utilisateur.php">Profil</a>
        <a href="Parametres.php">Paramètres</a>
      </nav>
    </aside>

    <main class="page_main main_tickets">
      <section class="card">
        <h2 class="card-title">Nouveau ticket</h2>
        <div id="formMessage" class="form-message" aria-live="polite"></div>

        <form id="ticketForm" action="Formulaire_de_création_de_ticket.php" method="post" novalidate>
          <div class="form_grid">
            <div class="field">
              <label for="project">Projet</label>
              <select id="project" name="project" required>
                <option value="" <?= $values['project'] === '' ? 'selected' : '' ?> disabled>Choisir un projet…</option>
                <option value="backoffice" <?= $values['project'] === 'backoffice' ? 'selected' : '' ?>>Back-office</option>
                <option value="site-vitrine" <?= $values['project'] === 'site-vitrine' ? 'selected' : '' ?>>Site vitrine</option>
                <option value="api" <?= $values['project'] === 'api' ? 'selected' : '' ?>>API / Intégrations</option>
              </select>
              <p class="field-error" id="error-project"></p>
            </div>

            <div class="field">
              <label for="priority">Priorité</label>
              <select id="priority" name="priority">
                <option value="medium" <?= $values['priority'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                <option value="high" <?= $values['priority'] === 'high' ? 'selected' : '' ?>>High</option>
                <option value="low" <?= $values['priority'] === 'low' ? 'selected' : '' ?>>Low</option>
              </select>
            </div>

            <div class="field form_grid_full">
              <label for="title">Titre</label>
              <input id="title" name="title" type="text" placeholder="Ex : Menu qui déborde sur mobile" required value="<?= e($values['title']) ?>">
              <p class="field-error" id="error-title"></p>
            </div>

            <div class="field form_grid_full">
              <label for="desc">Description</label>
              <textarea id="desc" name="desc" placeholder="Contexte, étapes, attendu / obtenu…"><?= e($values['desc']) ?></textarea>
              <p class="field-error" id="error-desc"></p>
            </div>

            <div class="field">
              <label for="status">Statut</label>
              <select id="status" name="status">
                <option value="new" <?= $values['status'] === 'new' ? 'selected' : '' ?>>Nouveau</option>
                <option value="progress" <?= $values['status'] === 'progress' ? 'selected' : '' ?>>En cours</option>
                <option value="waiting" <?= $values['status'] === 'waiting' ? 'selected' : '' ?>>En attente client</option>
                <option value="done" <?= $values['status'] === 'done' ? 'selected' : '' ?>>Terminé</option>
                <option value="to-validate" <?= $values['status'] === 'to-validate' ? 'selected' : '' ?>>À valider (client)</option>
                <option value="validated" <?= $values['status'] === 'validated' ? 'selected' : '' ?>>Validé</option>
                <option value="refused" <?= $values['status'] === 'refused' ? 'selected' : '' ?>>Refusé</option>
              </select>
            </div>

            <div class="field">
              <label for="assignee">Assigné à</label>
              <select id="assignee" name="assignee">
                <option value="eng" <?= $values['assignee'] === 'eng' ? 'selected' : '' ?>>Ingénieur Team</option>
                <option value="support" <?= $values['assignee'] === 'support' ? 'selected' : '' ?>>Support Team</option>
                <option value="design" <?= $values['assignee'] === 'design' ? 'selected' : '' ?>>Design Team</option>
              </select>
            </div>

            <div class="field">
              <label for="estimate">Temps estimé (h)</label>
              <input id="estimate" name="estimate" type="number" min="0" step="0.5" placeholder="Ex : 2" value="<?= e($values['estimate']) ?>">
              <p class="field-error" id="error-spent2"></p>
            </div>

            <div class="field">
              <label for="spent">Temps passé (h)</label>
              <input id="spent" name="spent" type="number" min="0" step="0.5" placeholder="Ex : 0" value="<?= e($values['spent']) ?>">
              <p class="field-error" id="error-spent"></p>
            </div>

            <div class="field form_grid_full">
              <label for="billing">Type de ticket</label>
              <select id="billing" name="billing">
                <option value="included" <?= $values['billing'] === 'included' ? 'selected' : '' ?>>Inclus</option>
                <option value="billable" <?= $values['billing'] === 'billable' ? 'selected' : '' ?>>Facturable</option>
              </select>

            </div>
          </div>

          <div class="form_actions">
            <button class="btn_primary" type="submit">Créer</button>
            <a class="btn_link" href="Liste_des_tickets.php">Annuler</a>
          </div>
        </form>
      </section>
    </main>
  </div>

</body>
</html>
