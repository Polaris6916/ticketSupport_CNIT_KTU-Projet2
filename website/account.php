<?php
    require_once __DIR__ . '/src/connexion.php';
    require_once __DIR__ . '/src/class/user.php';

    session_start();
    $user = $_SESSION['user'];

    if (!isset($_SESSION['connect'])) 
    {
        header('Location: login.php');
        exit;
    }

    $erreur = "";
    $sucess = false;
    if (isset($_POST['changePassword']))
    {
        $id = $_SESSION['role']->id;
        $password = $_POST['password'] ?? '';
        $passwordRepeat = $_POST['passwordRepeat'] ?? '';

        if ($password === '') {
            $erreur = 'Password is missing';
        }
        elseif ($passwordRepeat === '') {
            $erreur = 'passwordRepeat is missing';
        }
        elseif (!($password === $passwordRepeat))
        {
            $erreur = "Passord is not the same";
        }
        else
        {
            $user->changePassword($password);
            $sucess = true;
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket support - Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link href="assets/style/style.css" rel="stylesheet">
</head>
<body>
    <?php require __DIR__ . '/src/templates/navbar.php'; ?>
    <div class="sm:container livre-or">
        <h1>Account</h1>
        <br>
        <?php if ($erreur != ""): ?>
            <div class="alert theme-danger" role="alert">
                <p><?= htmlspecialchars($erreur) ?></p>
            </div>
            <br>
        <?php endif; ?>
        <?php if ($sucess): ?>
            <div class="alert theme-success" role="alert">
                <p>You have update your password</p>
            </div>
            <br>
        <?php endif;?>
        <form class="grid grid-cols-1 gap-5" method="post">
            <div class="grid gap-5">
                <div class="form-field md:g-col-6">
                    <label for="validationDefault01" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="validationDefault01" required>
                </div>
                <br>
                <div class="form-field md:g-col-6">
                    <label for="validationDefault02" class="form-label">Repeat Password</label>
                    <input type="password" name="passwordRepeat" class="form-control" id="validationDefault02" required>
                </div>
            </div>

            <div class="grid gap-5">
                <button class="btn-solid theme-danger justify-self-start" type="submit" name="changePassword">Change Password</button>
            </div>
        </form>
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>