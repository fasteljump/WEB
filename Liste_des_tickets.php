<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$tickets = [
    [
        'id' => 'ACC00009',
        'subject' => 'Problème sur l\'affichage mobile',
        'assignee' => 'Ingénieur Team',
        'status_class' => 'resolved',
        'status_label' => 'Resolved',
        'priority_class' => 'high',
        'priority_label' => 'High',
        'created' => '11 May 2023',
        'updated' => '21 May 2023',
        'project' => 'Back-office',
        'type' => 'Facturable',
        'description' => 'Sur mobile, le menu déborde et certains boutons deviennent impossibles à cliquer.',
        'estimate' => '2',
        'spent' => '1.5'
    ],
    [
        'id' => 'ACC00008',
        'subject' => 'Erreur 500 sur la page de connexion',
        'assignee' => 'Support Team',
        'status_class' => 'open',
        'status_label' => 'Open',
        'priority_class' => 'high',
        'priority_label' => 'High',
        'created' => '09 May 2023',
        'updated' => '20 May 2023',
        'project' => 'API / Intégrations',
        'type' => 'Facturable',
        'description' => 'La page de connexion renvoie parfois une erreur 500 quand le serveur est trop chargé.',
        'estimate' => '3',
        'spent' => '0.5'
    ],
    [
        'id' => 'ACC00007',
        'subject' => 'Menu qui déborde sur mobile',
        'assignee' => 'Support Team',
        'status_class' => 'progress',
        'status_label' => 'In progress',
        'priority_class' => 'med',
        'priority_label' => 'Medium',
        'created' => '10 May 2023',
        'updated' => '18 May 2023',
        'project' => 'Back-office',
        'type' => 'Inclus',
        'description' => 'Le menu mobile dépasse de l\'écran sur certaines tailles d\'appareil.',
        'estimate' => '1.5',
        'spent' => '1'
    ],
    [
        'id' => 'ACC00006',
        'subject' => 'Bug d\'alignement sur la carte projet',
        'assignee' => 'Design Team',
        'status_class' => 'closed',
        'status_label' => 'Closed',
        'priority_class' => 'low',
        'priority_label' => 'Low',
        'created' => '08 May 2023',
        'updated' => '16 May 2023',
        'project' => 'Site vitrine',
        'type' => 'Inclus',
        'description' => 'Le contenu de la carte projet n\'est pas bien aligné sur desktop.',
        'estimate' => '1',
        'spent' => '1'
    ]
];

$creationMessage = '';

if (isset($_GET['created_ticket']) && $_GET['created_ticket'] == '1') {
    $newTicket = [
        'id' => trim($_GET['ticket_id'] ?? 'ACC99999'),
        'subject' => trim($_GET['title'] ?? 'Nouveau ticket'),
        'assignee' => trim($_GET['assignee'] ?? 'Ingénieur Team'),
        'status_class' => trim($_GET['status_class'] ?? 'open'),
        'status_label' => trim($_GET['status_label'] ?? 'Open'),
        'priority_class' => trim($_GET['priority_class'] ?? 'med'),
        'priority_label' => trim($_GET['priority_label'] ?? 'Medium'),
        'created' => trim($_GET['created'] ?? date('d M Y')),
        'updated' => trim($_GET['updated'] ?? date('d M Y')),
        'project' => trim($_GET['project'] ?? 'Back-office'),
        'type' => trim($_GET['billing'] ?? 'Inclus'),
        'description' => trim($_GET['desc'] ?? ''),
        'estimate' => trim($_GET['estimate'] ?? '0'),
        'spent' => trim($_GET['spent'] ?? '0')
    ];

    array_unshift($tickets, $newTicket);
    $creationMessage = 'Le ticket ' . e($newTicket['id']) . ' a bien été traité côté serveur puis affiché dans le tableau PHP.';
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste des tickets — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
  <script src="Liste_des_tickets.js" defer></script>
</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Liste des tickets</h1>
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
        <a href="Liste_des_tickets.php" aria-current="page">Tickets</a>
        <a href="Formulaire_de_création_de_ticket.php">Créer un ticket</a>
        <a href="Profil_utilisateur.php">Profil</a>
        <a href="Parametres.php">Paramètres</a>
      </nav>
    </aside>

    <main class="page_main main_tickets">
      <?php if ($creationMessage !== ''): ?>
        <div class="form-message is-visible is-success" style="margin-bottom: 16px;"><?= $creationMessage ?></div>
      <?php endif; ?>

      <section class="filtre" aria-label="Filtrer des tickets">
        <form class="filtre-bar" action="Liste_des_tickets.php" method="get">
          <fieldset class="filtre-left">
            <legend class="sr-only">Filtrer par statut</legend>

            <label class="pill">
              <input type="radio" name="statut" value="all" checked>
              <span class="pill-inner"><span class="icon">☰</span>All</span>
            </label>

            <label class="pill">
              <input type="radio" name="statut" value="open">
              <span class="pill-inner"><span class="icon">○</span>Open</span>
            </label>

            <label class="pill">
              <input type="radio" name="statut" value="progress">
              <span class="pill-inner"><span class="icon">◷</span>In progress</span>
            </label>

            <label class="pill">
              <input type="radio" name="statut" value="resolved">
              <span class="pill-inner"><span class="icon">✓</span>Resolved</span>
            </label>

            <label class="pill">
              <input type="radio" name="statut" value="closed">
              <span class="pill-inner"><span class="icon">⦿</span>Closed</span>
            </label>
          </fieldset>

          <div class="filtre-right">
            <label class="select-pill">
              <span class="icon">⇅</span>
              <select name="tri" aria-label="Tri">
                <option value="latest" selected>Latest first</option>
                <option value="oldest">Oldest first</option>
              </select>
            </label>

            <label class="select-pill">
              <span class="icon">⚑</span>
              <select name="priority" aria-label="Priorité">
                <option value="all" selected>Priority</option>
                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>
              </select>
            </label>

            <div class="search">
              <label class="sr-only" for="q">Rechercher</label>
              <input id="q" name="q" type="search" placeholder="Search Tickets">
              <button class="search-btn" type="submit" aria-label="Rechercher">⌕</button>
            </div>
          </div>
        </form>
      </section>

      <section class="card" aria-label="Liste des tickets">
        <div class="page-head-row">
          <h2 class="card-title">Tickets</h2>
          <a class="btn_primary" href="Formulaire_de_création_de_ticket.php">+ Nouveau ticket</a>
        </div>

        <div class="table-wrap" style="margin-top: 12px;">
          <table>
            <thead>
              <tr>
                <th scope="col">Ticket</th>
                <th scope="col">Sujet</th>
                <th scope="col">Assigné</th>
                <th scope="col">Statut</th>
                <th scope="col">Priorité</th>
                <th scope="col">Créé</th>
                <th scope="col">Mis à jour</th>
              </tr>
            </thead>

            <tbody>
              <?php foreach ($tickets as $ticket): ?>
                <?php
                  $detailLink = 'Détail_d’un_ticket.php?' . http_build_query([
                      'id' => $ticket['id'],
                      'title' => $ticket['subject'],
                      'assignee' => $ticket['assignee'],
                      'status_class' => $ticket['status_class'],
                      'status_label' => $ticket['status_label'],
                      'priority_class' => $ticket['priority_class'],
                      'priority_label' => $ticket['priority_label'],
                      'project' => $ticket['project'],
                      'type' => $ticket['type'],
                      'description' => $ticket['description'],
                      'estimate' => $ticket['estimate'],
                      'spent' => $ticket['spent']
                  ]);
                ?>
                <tr>
                  <td class="mono"><?= e($ticket['id']) ?></td>
                  <td><a class="ticket-link" href="<?= e($detailLink) ?>"><?= e($ticket['subject']) ?></a></td>
                  <td><?= e($ticket['assignee']) ?></td>
                  <td><span class="status status-<?= e($ticket['status_class']) ?>"><?= e($ticket['status_label']) ?></span></td>
                  <td><span class="prio prio-<?= e($ticket['priority_class']) ?>"><?= e($ticket['priority_label']) ?></span></td>
                  <td><?= e($ticket['created']) ?></td>
                  <td><?= e($ticket['updated']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

</body>
</html>
