<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$project = [
    'nom_projet' => trim($_GET['nom_projet'] ?? 'Back-office'),
    'client' => trim($_GET['client'] ?? 'Thales'),
    'statut_projet' => trim($_GET['statut_projet'] ?? 'Actif'),
    'heures_incluses' => trim($_GET['heures_incluses'] ?? '50'),
    'consomme' => trim($_GET['consomme'] ?? '22'),
    'restant' => trim($_GET['restant'] ?? '28'),
    'progression' => trim($_GET['progression'] ?? '44'),
    'collabs' => (array) ($_GET['collabs'] ?? ['Ingénieur Team', 'Support Team'])
];

$message = '';
if (isset($_GET['project_updated']) && $_GET['project_updated'] == '1') {
    $message = 'Le projet ' . e($project['nom_projet']) . ' a bien été mis à jour côté serveur.';
}

$ticketsProjet = [
    [
        'id' => 'ACC00009',
        'sujet' => 'Problème sur l\'affichage mobile',
        'assigne' => 'Ingénieur Team',
        'statut_class' => 'open',
        'statut_label' => 'Open',
        'type' => 'Inclus'
    ],
    [
        'id' => 'ACC00007',
        'sujet' => 'Menu qui déborde sur mobile',
        'assigne' => 'Support Team',
        'statut_class' => 'progress',
        'statut_label' => 'In progress',
        'type' => 'Facturable'
    ]
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail d’un projet — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Détail projet</h1>
      <a class="bouton_deconnexion" href="Page_de_connexion.php">Déconnexion</a>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <nav class="sidebar_nav" aria-label="Navigation principale">
        <a href="Tableau_de_bord.php">Tableau de bord</a>
        <a href="Liste_des_projets.php">Projets</a>
        <a href="Creation_projet.php">Créer un projet</a>
        <a href="Detail_projet.php" aria-current="page">Détail projet</a>
        <a href="Edition_projet.php">Éditer projet</a>
        <a href="Liste_des_tickets.php">Tickets</a>
        <a href="Formulaire_de_création_de_ticket.php">Créer un ticket</a>
        <a href="Profil_utilisateur.php">Profil</a>
        <a href="Parametres.php">Paramètres</a>
      </nav>
    </aside>

    <main class="page_main main_tickets">
      <?php if ($message !== ''): ?>
        <div class="form-message is-visible is-success" style="margin-bottom: 16px;"><?= $message ?></div>
      <?php endif; ?>

      <nav class="breadcrumb" aria-label="Fil d'Ariane">
        <a class="back-link" href="Liste_des_projets.php">← Retour à la liste</a>
        <span class="sep">/</span>
        <span class="breadcrumb-current">Projet “<?= e($project['nom_projet']) ?>”</span>
      </nav>

      <section class="card ticket-head" aria-label="En-tête projet">
        <div>
          <h2 class="card-title"><?= e($project['nom_projet']) ?></h2>
          <p class="card-muted">Client : <?= e($project['client']) ?> • Statut : <?= e($project['statut_projet']) ?></p>
        </div>

        <div class="form_actions">
          <a class="btn_link" href="Creation_projet.php">Créer un projet</a>
          <a class="btn_primary" href="Edition_projet.php?<?= e(http_build_query($project)) ?>">Éditer</a>
        </div>
      </section>

      <section class="projects-grid" aria-label="Résumé projet">
        <article class="card project-card">
          <h3 class="card-title">Contrat</h3>
          <p class="muted">Forfait : <?= e($project['heures_incluses']) ?>h / an</p>
          <div class="project-meta">
            <div>Consommé : <?= e($project['consomme']) ?>h</div>
            <div>Restant : <?= e($project['restant']) ?>h</div>
            <div class="progress" aria-label="Progression">
              <span style="width: <?= e($project['progression']) ?>%;"></span>
            </div>
          </div>
        </article>

        <article class="card project-card">
          <h3 class="card-title">Collaborateurs</h3>
          <ul class="muted" style="margin: 10px 0 0; padding-left: 18px;">
            <?php foreach ($project['collabs'] as $collab): ?>
              <li><?= e($collab) ?></li>
            <?php endforeach; ?>
          </ul>
        </article>

        <article class="card project-card">
          <h3 class="card-title">Règles facturation</h3>
          <p class="muted" style="margin-top: 10px;">
            Quand les heures incluses sont épuisées : marquer les nouveaux tickets comme “facturables”.
          </p>
        </article>
      </section>

      <section class="card" aria-label="Tickets du projet">
        <h3 class="card-title">Tickets liés au projet</h3>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th scope="col">Ticket</th>
                <th scope="col">Sujet</th>
                <th scope="col">Assigné</th>
                <th scope="col">Statut</th>
                <th scope="col">Type</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ticketsProjet as $ticket): ?>
                <tr>
                  <td class="mono"><?= e($ticket['id']) ?></td>
                  <td><a class="ticket-link" href="Détail_d’un_ticket.php?id=<?= e($ticket['id']) ?>"><?= e($ticket['sujet']) ?></a></td>
                  <td><?= e($ticket['assigne']) ?></td>
                  <td><span class="status status-<?= e($ticket['statut_class']) ?>"><?= e($ticket['statut_label']) ?></span></td>
                  <td><?= e($ticket['type']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="form_actions">
          <a class="btn_primary" href="Formulaire_de_création_de_ticket.php">Créer un ticket</a>
          <a class="btn_link" href="Liste_des_tickets.php">Voir tous les tickets</a>
        </div>
      </section>
    </main>
  </div>

</body>
</html>
