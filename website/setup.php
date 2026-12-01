<?php
    session_start();
    require_once __DIR__ . '/src/connexion.php';
    require_once __DIR__ . '/src/class/role.php';
    require_once __DIR__ . '/src/class/user.php';

    $stmt = $conn->prepare('SELECT id FROM user WHERE role_id = 3');
    $stmt->execute();
    
    $result = $stmt->get_result();  // récupère le résultat de la requête
    $utilisateur = $result->fetch_assoc(); // une ligne sous forme de tableau
    $stmt->close();

    $erreur = '';
    
    if ($utilisateur)
    {
        header('Location: index.php');
        exit;
    }
    if (isset($_POST['signIn'])) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? ''; // pas de htmlspecialchars ici
        $passwordRepeat = $_POST['passwordRepeat'] ?? ''; // pas de htmlspecialchars ici

        if ($username === '') {
            $erreur = 'Username is missing';
        }
        elseif ($password === '') {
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
            // Le pseudo existe-t-il déjà ?
            $stmt = $conn->prepare('SELECT id FROM user WHERE username = ?');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $existe = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($existe) {
                $erreur = "Ce nom d'utilisateur est déjà pris.";
            } 
            else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $role = getRoleIdByName("admin");
                $erreur = $hash;

                $stmt = $conn->prepare('INSERT INTO user (username, password_hash, role_id) VALUES (?, ?, ?)');
                $stmt->bind_param('ssi', $username, $hash, $role); //
                $stmt->execute();
                $newId = $conn->insert_id;
                $stmt->close();

                $date = date('Y-m-d H:i:s');
                $user = new User($newId, $username, $hash, getRoleByID($role), $date);

                $_SESSION['connect'] = true;
                $_SESSION['user'] = $user;

                header('Location: index.php');
                exit;
            }
        }
    }

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket support - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link href="assets/style/style.css" rel="stylesheet">
</head>
<body>
    <?php require __DIR__ . '/src/templates/navbar.php'; ?>
    <div class="sm:container livre-or">
        <h1>Setup</h1>
        <br>
        <?php if ($erreur): ?>
            <div class="alert theme-danger" role="alert">
                <p><?= htmlspecialchars($erreur) ?></p>
                <br>
            </div>
        <?php endif; ?>
        <form class="grid grid-cols-1 gap-5" method="post">
            <div class="grid gap-5">
                <div class="form-field md:g-col-6">
                    <label for="validationDefault01" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" id="validationDefault01" value="admin" required>
                </div>
                <br>
                <div class="form-field md:g-col-6">
                    <label for="validationDefault03" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="validationDefault03" required>
                </div>
                <br>
                <div class="form-field md:g-col-6">
                    <label for="validationDefault04" class="form-label">Repeat Password</label>
                    <input type="password" name="passwordRepeat" class="form-control" id="validationDefault04" required>
                </div>
            </div>
            <button class="btn-solid theme-primary justify-self-start" type="submit" name="signIn">Submit form</button>
        </form>
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>