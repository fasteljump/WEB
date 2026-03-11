<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$values = [
    'prenom' => '',
    'nom' => '',
    'email' => '',
    'role' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['prenom'] = trim($_POST['prenom'] ?? '');
    $values['nom'] = trim($_POST['nom'] ?? '');
    $values['email'] = trim($_POST['email'] ?? '');
    $values['role'] = trim($_POST['role'] ?? '');

    header('Location: Page_de_connexion.php?inscription=ok&email=' . urlencode($values['email']));
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Créer mon profil</title>
  <link rel="stylesheet" href="styles.css">
  <script src="inscription.js" defer></script>

</head>

<body>
  <main class="authentification">
    <div class="card" style="width: min(640px, 100%);">
      <h1 class="card-title">Créer mon profil</h1>
      <div id="formMessage" class="form-message" aria-live="polite"></div>
      <form id="inscription" action="inscription.php" method="post" style="margin-top:16px;" novalidate>
        <div class="form_grid">
          <div class="field">
            <label for="prenom">Prénom</label>
            <input id="prenom" name="prenom" type="text" value="<?= e($values['prenom']) ?>">
            <p class="field-error" id="error-prenom"></p>
          </div>

          <div class="field">
            <label for="nom">Nom</label>
            <input id="nom" name="nom" type="text" value="<?= e($values['nom']) ?>">
            <p class="field-error" id="error-nom"></p>
          </div>

          <div class="field">
            <label for="email_signup">Email</label>
            <input id="email_signup" name="email" type="email" autocomplete="email" value="<?= e($values['email']) ?>">
            <p class="field-error" id="error-email"></p>
          </div>

          <div class="field">
            <label for="role">Rôle</label>
            <select id="role" name="role">
              <option value="">— Choisir —</option>
              <option value="client" <?= $values['role'] === 'client' ? 'selected' : '' ?>>Client</option>
              <option value="collaborateur" <?= $values['role'] === 'collaborateur' ? 'selected' : '' ?>>Collaborateur</option>
              <option value="admin" <?= $values['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
            </select>
            <p class="field-error" id="error-role"></p>
          </div>

          <div class="field form_grid_full">
            <label for="password_signup">Mot de passe</label>
            <input id="password_signup" name="password" type="password" minlength="6" placeholder="6 caractères minimum">
            <p class="field-error" id="error-mdp"></p>
          </div>

          <div class="field form_grid_full">
            <label for="password_confirm">Confirmer le mot de passe</label>
            <input id="password_confirm" name="password_confirm" type="password" minlength="6">
            <p class="field-error" id="error-mdpp"></p>
          </div>
        </div>

        <div class="form_actions">
          <button class="btn_primary" type="submit">Créer mon profil</button>
          <a class="btn_link" href="Page_de_connexion.php">Annuler</a>
        </div>
      </form>
    </div>
  </main>

</body>
</html>
