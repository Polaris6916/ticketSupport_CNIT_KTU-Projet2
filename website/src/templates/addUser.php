<?php
    require_once __DIR__ . '/../connexion.php';
    require_once __DIR__ . '/../class/role.php';
    require_once __DIR__ . '/../class/user.php';

    //session_start();
    $user = $_SESSION['user'];
    $addUser = false;

    if (!isset($_SESSION['connect'])) 
    {
        header('Location: login.php');
    }

    if (!$user->isAdmin())
        header('Location: index.php');

    $erreur = "";
    $sucess = false;
    if (isset($_POST['add']))
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordRepeat = $_POST['passwordRepeat'] ?? '';
        $roleId = $_POST['roleId'] ?? null;

        if ($username === '')
        {
            $erreur = "username is missing";
        }
        elseif ($password === '')
        {
            $erreur = "password is missing";
        }
        elseif ($passwordRepeat === '')
        {
            $erreur = "passwordRepeat is missing";
        }
        elseif ($passwordRepeat == null)
        {
            $erreur = "role is missing";
        }
        elseif (!($password === $passwordRepeat))
        {
            $erreur = "Passord is not the same";
        }
        elseif (isExistUser($username))
        {
            $erreur = "User already exist";   
        }
        else
        {
            addUser($username, $password, getRoleByID($roleId));
            $sucess = true;
            $addUser = true;
        }
    }
?>
<html>
    <body>
        <br>
        <button type="button" class="btn-solid theme-success" data-bs-toggle="dialog" data-bs-target="#exampleDialog">
            Add new user
        </button>
        <?php if ($erreur != ""): ?>
            <br>
            <br>
            <div class="alert theme-danger" role="alert">
                <p><?= htmlspecialchars($erreur) ?></p>
            </div>
            <br>
        <?php endif; ?>
        <?php if ($sucess): ?>
            <br>
            <br>
            <div class="alert theme-success" role="alert">
                <p>Succes add user</p>
            </div>
            <br>
        <?php endif;?>
        
        <form method="post">
            <dialog class="dialog" id="exampleDialog">
                <div class="dialog-header">
                    <h1 class="dialog-title">Add new user</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                </div>
                <div class="dialog-body">
                    <div>
                        <div>
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" id="username" required>
                        </div>
                        <br>
                        <div>
                            <label for="roleId" class="form-label">Role</label>
                            <select class="form-control" name="roleId" id="roleId">
                                <?php foreach($roles as $role) {?>
                                    <option value="<?= $role->getId() ?>"><?= $role->getName() ?></option>
                                <?php }?>
                            </select>
                        </div>
                        <br>
                        <div>
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="password" required>
                        </div>
                        <br>
                        <div>
                            <label for="passwordRepeat" class="form-label">Repeat Password</label>
                            <input type="password" name="passwordRepeat" class="form-control" id="passwordRepeat" required>
                        </div>
                    </div>
                </div>
                <div class="dialog-footer">
                    <button type="button" class="btn-solid theme-secondary" data-bs-dismiss="dialog">Close</button>
                    <button type="submit" name="add" class="btn-solid theme-primary">Add</button>
                </div>
            </dialog>
        </form>
        <br>
    </body>
</html>