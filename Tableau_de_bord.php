<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$message = '';
if (isset($_GET['login']) && $_GET['login'] === 'ok') {
    $message = 'Connexion réussie pour ' . e($_GET['email'] ?? '') . '.';
}

$recentTickets = [
    [
        'id' => 'ACC00009',
        'subject' => 'Problème sur l\'affichage mobile',
        'priority_class' => 'high',
        'priority_label' => 'High',
        'status_class' => 'open',
        'status_label' => 'Open'
    ],
    [
        'id' => 'ACC00007',
        'subject' => 'Menu qui déborde sur mobile',
        'priority_class' => 'med',
        'priority_label' => 'Medium',
        'status_class' => 'progress',
        'status_label' => 'In progress'
    ]
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tableau de bord — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <header>
    <nav class="menu" aria-label="Barre du haut">
      <img class="image2" src="image1.png" alt="Logo de l'application">
      <h1 class="tableau_de_bord">Tableau de bord</h1>
      <a class="bouton_deconnexion" href="Page_de_connexion.php">Déconnexion</a>
    </nav>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <nav class="sidebar_nav" aria-label="Navigation principale">
        <a href="Tableau_de_bord.php" aria-current="page">Tableau de bord</a>
        <a href="Liste_des_projets.php">Projets</a>
        <a href="Creation_projet.php">Créer un projet</a>
        <a href="Detail_projet.php">Détail projet</a>
        <a href="Edition_projet.php">Éditer projet</a>
        <a href="Liste_des_tickets.php">Tickets</a>
        <a href="Formulaire_de_création_de_ticket.php">Créer un ticket</a>
        <a href="Profil_utilisateur.php">Profil</a>
        <a href="Parametres.php">Paramètres</a>
      </nav>
    </aside>

    <main class="tableau_main" id="contenu">
      <?php if ($message !== ''): ?>
        <div class="form-message is-visible is-success" style="margin-bottom: 16px;"><?= $message ?></div>
      <?php endif; ?>

      <section class="card">
        <h2 class="card-title">Vue d’ensemble</h2>
      </section>

      <section class="ticket_ouvert" aria-label="Statistiques tickets">
        <article class="kpi card">
          <h3>Tickets ouverts</h3>
          <p class="kpi-number">12</p>
          <p class="card-muted">à traiter</p>
        </article>

        <article class="kpi card">
          <h3>En cours</h3>
          <p class="kpi-number">5</p>
          <p class="card-muted">assignés</p>
        </article>

        <article class="kpi card">
          <h3>À valider</h3>
          <p class="kpi-number">3</p>
          <p class="card-muted">par le client</p>
        </article>

        <article class="kpi card">
          <h3>Heures restantes</h3>
          <p class="kpi-number">28h</p>
          <p class="card-muted">sur le projet “Back-office”</p>
        </article>
      </section>

      <section class="card" aria-label="Tickets récents">
        <h2 class="card-title">Tickets récents</h2>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th scope="col">Ticket</th>
                <th scope="col">Sujet</th>
                <th scope="col">Priorité</th>
                <th scope="col">Statut</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentTickets as $ticket): ?>
                <tr>
                  <td class="mono"><?= e($ticket['id']) ?></td>
                  <td><a class="ticket-link" href="Détail_d’un_ticket.php?id=<?= e($ticket['id']) ?>"><?= e($ticket['subject']) ?></a></td>
                  <td><span class="prio prio-<?= e($ticket['priority_class']) ?>"><?= e($ticket['priority_label']) ?></span></td>
                  <td><span class="status status-<?= e($ticket['status_class']) ?>"><?= e($ticket['status_label']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

      <section class="card" aria-label="À venir">
        <h2 class="card-title">À venir</h2>
      </section>
    </main>
  </div>

</body>
</html>
