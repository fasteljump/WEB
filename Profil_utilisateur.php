<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$values = [
    'prenom' => 'Noé',
    'nom' => 'GOUY',
    'email' => 'noe@mail.com',
    'role' => 'collaborateur',
    'bio' => 'Développeur front... ect...'
];

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? $value);
    }

    $message = 'Profil traité côté serveur.';
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil utilisateur — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Profil</h1>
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
        <a href="Formulaire_de_création_de_ticket.php">Créer un ticket</a>
        <a href="Profil_utilisateur.php" aria-current="page">Profil</a>
        <a href="Parametres.php">Paramètres</a>
      </nav>
    </aside>

    <main class="page_main main_tickets">
      <section class="card">
        <h2 class="card-title">Mon profil</h2>
      </section>

      <section class="card">
        <h3 class="card-title">Informations</h3>
        <?php if ($message !== ''): ?>
          <div class="form-message is-visible is-success" style="margin: 12px 0;"><?= $message ?></div>
        <?php endif; ?>

        <form action="Profil_utilisateur.php" method="post" style="margin-top: 12px;">
          <div class="form_grid">
            <div class="field">
              <label for="prenom_p">Prénom</label>
              <input id="prenom_p" name="prenom" type="text" value="<?= e($values['prenom']) ?>">
            </div>

            <div class="field">
              <label for="nom_p">Nom</label>
              <input id="nom_p" name="nom" type="text" value="<?= e($values['nom']) ?>">
            </div>

            <div class="field">
              <label for="email_p">Email</label>
              <input id="email_p" name="email" type="email" value="<?= e($values['email']) ?>">
            </div>

            <div class="field">
              <label for="role_p">Rôle</label>
              <select id="role_p" name="role">
                <option value="collaborateur" <?= $values['role'] === 'collaborateur' ? 'selected' : '' ?>>Collaborateur</option>
                <option value="client" <?= $values['role'] === 'client' ? 'selected' : '' ?>>Client</option>
                <option value="admin" <?= $values['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
              </select>
            </div>

            <div class="field form_grid_full">
              <label for="bio">Info sur le user</label>
              <textarea id="bio" name="bio" placeholder="Une petite description…"><?= e($values['bio']) ?></textarea>
            </div>
          </div>

          <div class="form_actions">
            <button class="btn_primary" type="submit">Ajouter l'utilisateur</button>
            <a class="btn_link" href="Tableau_de_bord.php">Retour</a>
          </div>
        </form>
      </section>
    </main>
  </div>

</body>
</html>
