<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    header('Location: Page_de_connexion.php?reset=ok&email=' . urlencode($email));
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mot de passe oublié</title>
  <link rel="stylesheet" href="styles.css">
  <script src="mot_passe.js" defer></script>
</head>

<body>
  <main class="authentification">
    <div class="card" style="width: min(520px, 100%);">
      <h1 class="card-title">Mot de passe oublié</h1>
      <div id="formMessage" class="form-message" aria-live="polite"></div>

      <form id="mot_passe" action="mot_passe_oublie.php" method="post" style="margin-top:16px;" novalidate>
        <div class="field" style="margin:0;">
          <label for="email_reset">Email</label>
          <input id="email_reset" name="email" type="email" autocomplete="email" placeholder="ex: nom@mail.com" value="<?= e($email) ?>">
          <p class="field-error" id="error-reset"></p>
        </div>

        <div class="form_actions">
          <button class="btn_primary" type="submit">Envoyer le lien</button>
          <a class="btn_link" href="Page_de_connexion.php">Retour</a>
        </div>
      </form>
    </div>
  </main>

</body>
</html>
