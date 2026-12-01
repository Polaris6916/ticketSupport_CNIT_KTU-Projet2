<?php
    session_start();

    require_once __DIR__ . '/src/class/user.php';

    $erreur = '';

    if (isset($_POST['login'])) {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = getUserByUsername($username);

        if ($user != NULL)
        {
            if (password_verify($password, $user->getPasswordHash()))
            {
                $_SESSION['connect'] = true;
                $_SESSION['user'] = $user;

                header('Location: index.php');
                exit;
            }
        }
        $erreur = 'Identifiant ou mot de passe incorrect.';
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <head>
        <meta charset="UTF-8">
        <title>Ticket support - Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
        <link href="assets/style/style.css" rel="stylesheet">

    </head>
</head>
<body>
    <?php require __DIR__ . '/src/templates/navbar.php'; ?>
    <div class="sm:container livre-or">
        <h1>Login</h1>
        <br>
        <?php if ($erreur): ?>
            <div class="alert theme-danger" role="alert">
                <p><?= htmlspecialchars($erreur) ?></p>
            </div>
            <br>
        <?php endif; ?>
        <form class="grid grid-cols-1 gap-5" method="post">
            <div class="grid gap-5">
                <div class="form-field md:g-col-6">
                    <label for="validationDefault01" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" id="validationDefault01" value="<?php echo $username ?? ""; ?>" required>
                </div>
                <br>
                <div class="form-field md:g-col-6">
                    <label for="validationDefault02" class="form-label">Repeat Password</label>
                    <input type="password" name="password" class="form-control" id="validationDefault02" required>
                </div>
            </div>

            <div class="grid gap-5">
                <button class="btn-solid theme-primary justify-self-start" type="submit" name="login">Log in</button>
            </div>
        </form>
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>