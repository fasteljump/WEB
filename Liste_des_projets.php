<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$projects = [
    [
        'nom_projet' => 'Back-office',
        'client' => 'Thales',
        'collabs' => ['Ingénieur Team', 'Support Team'],
        'heures_incluses' => '50',
        'consomme' => '22',
        'restant' => '28',
        'progression' => 44,
        'statut_projet' => 'Actif'
    ],
    [
        'nom_projet' => 'Site vitrine',
        'client' => 'Roger',
        'collabs' => ['Design Team'],
        'heures_incluses' => '20',
        'consomme' => '18',
        'restant' => '2',
        'progression' => 90,
        'statut_projet' => 'En pause'
    ],
    [
        'nom_projet' => 'API / Intégrations',
        'client' => 'DJI',
        'collabs' => ['Ingénieur Team'],
        'heures_incluses' => '80',
        'consomme' => '12',
        'restant' => '68',
        'progression' => 15,
        'statut_projet' => 'Actif'
    ]
];

$message = '';

if (isset($_GET['project_created']) && $_GET['project_created'] == '1') {
    $newProject = [
        'nom_projet' => trim($_GET['nom_projet'] ?? 'Nouveau projet'),
        'client' => trim($_GET['client_label'] ?? 'Client'),
        'collabs' => array_filter((array) ($_GET['collabs'] ?? [])),
        'heures_incluses' => trim($_GET['heures_incluses'] ?? '0'),
        'consomme' => '0',
        'restant' => trim($_GET['heures_incluses'] ?? '0'),
        'progression' => 0,
        'statut_projet' => trim($_GET['statut_projet_label'] ?? 'Actif')
    ];

    if ($newProject['collabs'] === []) {
        $newProject['collabs'] = ['Aucun collaborateur'];
    }

    array_unshift($projects, $newProject);
    $message = 'Le projet ' . e($newProject['nom_projet']) . ' a bien été traité côté serveur.';
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste des projets — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Projets</h1>
      <a class="bouton_deconnexion" href="Page_de_connexion.php">Déconnexion</a>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <nav class="sidebar_nav" aria-label="Navigation principale">
        <a href="Tableau_de_bord.php">Tableau de bord</a>
        <a href="Liste_des_projets.php" aria-current="page">Projets</a>
        <a href="Creation_projet.php">Créer un projet</a>
        <a href="Detail_projet.php">Détail projet</a>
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

      <section class="card page-head">
        <div class="page-head-row">
          <h2 class="card-title">Liste des projets</h2>
          <a class="btn_primary" href="Creation_projet.php">+ Nouveau projet</a>
        </div>
      </section>

      <section class="projects-grid" aria-label="Cartes projets">
        <?php foreach ($projects as $project): ?>
          <?php
            $detailLink = 'Detail_projet.php?' . http_build_query([
                'nom_projet' => $project['nom_projet'],
                'client' => $project['client'],
                'statut_projet' => $project['statut_projet'],
                'heures_incluses' => $project['heures_incluses'],
                'consomme' => $project['consomme'],
                'restant' => $project['restant'],
                'progression' => $project['progression'],
                'collabs' => $project['collabs']
            ]);
          ?>
          <article class="card project-card">
            <h3 class="card-title"><?= e($project['nom_projet']) ?></h3>
            <p class="muted">Client : <?= e($project['client']) ?></p>

            <div class="project-meta">
              <div>Collaborateurs : <?= e(implode(', ', $project['collabs'])) ?></div>
              <div>Contrat : <?= e($project['heures_incluses']) ?>h • Consommé : <?= e($project['consomme']) ?>h • Restant : <?= e($project['restant']) ?>h</div>

              <div class="progress" aria-label="Progression heures consommées">
                <span style="width: <?= e($project['progression']) ?>%;"></span>
              </div>
            </div>

            <div class="form_actions">
              <a class="btn_link" href="Liste_des_tickets.php">Voir les tickets</a>
              <a class="btn_primary" href="<?= e($detailLink) ?>">Détails</a>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    </main>
  </div>

</body>
</html>
