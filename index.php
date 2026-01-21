<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>idunn</title>
</head>
<body>
    <?php if (isset($_GET['error'])): ?>
    <p class="error">Credenziali non valide. Riprova.</p>
<?php endif; ?>

<form method="post" action="login-process.php">
    <label for="username">Nome utente (email istituzionale)</label>
    <input type="text" id="username" name="username" required autocomplete="username">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required autocomplete="current-password">

    <button type="submit">Accedi</button>
</form>
</body>
</html>