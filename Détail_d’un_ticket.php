<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$defaultTickets = [
    'ACC00009' => [
        'id' => 'ACC00009',
        'title' => 'Problème sur l\'affichage mobile',
        'status_class' => 'resolved',
        'status_label' => 'Resolved',
        'priority_class' => 'high',
        'priority_label' => 'High',
        'project' => 'Back-office',
        'assignee' => 'Ingénieur Team',
        'type' => 'Facturable',
        'description' => 'Sur mobile (&lt; 480px), le menu déborde et certains boutons deviennent impossibles à cliquer.',
        'spent' => '1.5',
        'estimate' => '2'
    ],
    'ACC00007' => [
        'id' => 'ACC00007',
        'title' => 'Menu qui déborde sur mobile',
        'status_class' => 'progress',
        'status_label' => 'In progress',
        'priority_class' => 'med',
        'priority_label' => 'Medium',
        'project' => 'Back-office',
        'assignee' => 'Support Team',
        'type' => 'Inclus',
        'description' => 'Le menu mobile dépasse de l\'écran sur certaines tailles d\'appareil.',
        'spent' => '1',
        'estimate' => '1.5'
    ]
];

$ticketId = trim($_GET['id'] ?? 'ACC00009');
$ticket = $defaultTickets[$ticketId] ?? $defaultTickets['ACC00009'];

if (isset($_GET['title'])) {
    $ticket = [
        'id' => $ticketId,
        'title' => trim($_GET['title'] ?? $ticket['title']),
        'status_class' => trim($_GET['status_class'] ?? $ticket['status_class']),
        'status_label' => trim($_GET['status_label'] ?? $ticket['status_label']),
        'priority_class' => trim($_GET['priority_class'] ?? $ticket['priority_class']),
        'priority_label' => trim($_GET['priority_label'] ?? $ticket['priority_label']),
        'project' => trim($_GET['project'] ?? $ticket['project']),
        'assignee' => trim($_GET['assignee'] ?? $ticket['assignee']),
        'type' => trim($_GET['type'] ?? $ticket['type']),
        'description' => trim($_GET['description'] ?? $ticket['description']),
        'spent' => trim($_GET['spent'] ?? $ticket['spent']),
        'estimate' => trim($_GET['estimate'] ?? $ticket['estimate'])
    ];
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail d’un ticket — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Détail du ticket</h1>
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
      <nav class="breadcrumb" aria-label="Fil d'Ariane">
        <a class="back-link" href="Liste_des_tickets.php">← Retour à la liste</a>
        <span class="sep">/</span>
        <span class="breadcrumb-current">Ticket <?= e($ticket['id']) ?></span>
      </nav>

      <section class="card ticket-head" aria-label="En-tête du ticket">
        <div>
          <p class="mono" style="margin:0;"><?= e($ticket['id']) ?></p>
          <h2 class="ticket-title"><?= e($ticket['title']) ?></h2>

          <div class="ticket-badges" aria-label="Statut et priorité">
            <span class="status status-<?= e($ticket['status_class']) ?>"><?= e($ticket['status_label']) ?></span>
            <span class="prio prio-<?= e($ticket['priority_class']) ?>"><?= e($ticket['priority_label']) ?></span>
          </div>
        </div>

        <div class="form_actions">
          <a class="btn_link" href="Formulaire_de_création_de_ticket.php">Dupliquer</a>
          <a class="btn_primary" href="Liste_des_tickets.php">Marquer comme traité</a>
        </div>
      </section>

      <section class="ticket-detail-layout" aria-label="Contenu du ticket">
        <div class="ticket-main">
          <section class="card">
            <h3 class="card-title">Description</h3>
            <p class="card-muted">Contexte + étapes + attendu / obtenu.</p>

            <p style="margin-top:12px;">
              <?= e($ticket['description']) ?>
            </p>
            <ul style="margin: 10px 0 0; padding-left: 18px;">
              <li>Étapes : ouvrir la page &gt; réduire la fenêtre &gt; ouvrir le menu</li>
              <li>Attendu : menu visible et utilisable</li>
              <li>Obtenu : problème visuel signalé</li>
            </ul>
          </section>

          <section class="card">
            <h3 class="card-title">Suivi du temps</h3>

            <div class="table-wrap" style="margin-top:12px;">
              <table>
                <thead>
                  <tr>
                    <th scope="col">Date</th>
                    <th scope="col">Durée</th>
                    <th scope="col">Collaborateur</th>
                    <th scope="col">Commentaire</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>20/05/2023</td>
                    <td><?= e($ticket['spent']) ?>h</td>
                    <td><?= e($ticket['assignee']) ?></td>
                    <td class="muted">Données affichées depuis le ticket sélectionné</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <section class="card">
            <h3 class="card-title">Validation client</h3>
            <p class="card-muted">Si le ticket est facturable, le client peut accepter ou refuser.</p>

            <div class="form_actions">
              <a class="btn_primary" href="#">Valider la facturation</a>
              <a class="btn_link" href="#">Refuser (avec commentaire)</a>
            </div>
          </section>

          <section class="card">
            <h3 class="card-title">Commentaires</h3>

            <article class="comment">
              <header class="comment-head">
                <p style="margin:0;"><strong>Sam</strong> <span class="muted">• Support Team</span></p>
                <time class="muted" datetime="2023-05-18">18 May 2023</time>
              </header>
              <p class="comment-body">Exemple de commentaire statique conservé.</p>
            </article>

            <form class="comment-form" action="#" method="post">
              <label for="new-comment" class="sr-only">Ajouter un commentaire</label>
              <textarea id="new-comment" name="comment" placeholder="Ajouter un commentaire..."></textarea>
              <button class="btn_primary" type="submit">Publier</button>
            </form>
          </section>
        </div>

        <aside class="ticket-side">
          <section class="card">
            <h3 class="card-title">Informations</h3>

            <dl class="meta">
              <div class="meta-row">
                <dt>Projet</dt>
                <dd><a class="ticket-link" href="Detail_projet.php"><?= e($ticket['project']) ?></a></dd>
              </div>

              <div class="meta-row">
                <dt>Assigné</dt>
                <dd><?= e($ticket['assignee']) ?></dd>
              </div>

              <div class="meta-row">
                <dt>Type</dt>
                <dd><?= e($ticket['type']) ?></dd>
              </div>

              <div class="meta-row">
                <dt>Temps total</dt>
                <dd><?= e($ticket['spent']) ?>h / estimé <?= e($ticket['estimate']) ?>h</dd>
              </div>

              <div class="meta-row">
                <dt>Tags</dt>
                <dd class="tags">
                  <span class="tag">ticket</span>
                  <span class="tag">php</span>
                  <span class="tag">frontend</span>
                </dd>
              </div>
            </dl>
          </section>

          <section class="card">
            <h3 class="card-title">Actions rapides</h3>
            <div class="form_actions">
              <a class="btn_link" href="Liste_des_tickets.php">Retour liste</a>
              <a class="btn_link" href="Formulaire_de_création_de_ticket.php">Créer un ticket</a>
            </div>
          </section>
        </aside>
      </section>
    </main>
  </div>

</body>
</html>
