<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$values = [
    'notif' => ['email'],
    'lang' => 'fr',
    'density' => 'comfortable'
];

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['notif'] = $_POST['notif'] ?? [];
    $values['lang'] = trim($_POST['lang'] ?? 'fr');
    $values['density'] = trim($_POST['density'] ?? 'comfortable');
    $message = 'Préférences enregistrées côté serveur.';
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Paramètres — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Paramètres</h1>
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
        <a href="Profil_utilisateur.php">Profil</a>
        <a href="Parametres.php" aria-current="page">Paramètres</a>
      </nav>
    </aside>

    <main class="page_main main_tickets">
      <section class="card">
        <h2 class="card-title">Paramètres</h2>
      </section>

      <section class="card">
        <h3 class="card-title">Préférences</h3>
        <?php if ($message !== ''): ?>
          <div class="form-message is-visible is-success" style="margin: 12px 0;"><?= $message ?></div>
        <?php endif; ?>

        <form action="Parametres.php" method="post" style="margin-top: 12px;">
          <fieldset class="form_block">
            <legend class="form_legend">Notifications</legend>

            <div class="checks">
              <label class="check"><input type="checkbox" name="notif[]" value="email" <?= in_array('email', $values['notif'], true) ? 'checked' : '' ?>> <span>Email</span></label>
              <label class="check"><input type="checkbox" name="notif[]" value="app" <?= in_array('app', $values['notif'], true) ? 'checked' : '' ?>> <span>Dans l’application</span></label>
            </div>
          </fieldset>

          <fieldset class="form_block" style="margin-top: 12px;">
            <legend class="form_legend">Affichage</legend>

            <div class="form_grid">
              <div class="field">
                <label for="lang">Langue</label>
                <select id="lang" name="lang">
                  <option value="fr" <?= $values['lang'] === 'fr' ? 'selected' : '' ?>>Français</option>
                  <option value="en" <?= $values['lang'] === 'en' ? 'selected' : '' ?>>English</option>
                </select>
              </div>

              <div class="field">
                <label for="density">Mode</label>
                <select id="density" name="density">
                  <option value="comfortable" <?= $values['density'] === 'comfortable' ? 'selected' : '' ?>>Dark</option>
                  <option value="compact" <?= $values['density'] === 'compact' ? 'selected' : '' ?>>Light</option>
                </select>
              </div>
            </div>
          </fieldset>

          <div class="form_actions">
            <button class="btn_primary" type="submit">Sauvegarder</button>
            <a class="btn_link" href="Tableau_de_bord.php">Retour</a>
          </div>
        </form>
      </section>
    </main>
  </div>

</body>
</html>
