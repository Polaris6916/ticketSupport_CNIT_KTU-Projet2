<?php
    require_once __DIR__ . '/src/connexion.php';
    require_once __DIR__ . '/src/class/role.php';
    require_once __DIR__ . '/src/class/user.php';
    
    session_start();
    $user = $_SESSION['user'];
    $users = getAllUser();

    if (!isset($_SESSION['connect'])) 
    {
        header('Location: login.php');
        exit;
    }

    if (!$user->isAdmin())
    {
        header('Location: index.php');
        exit;
    }

    if (isset($_POST['delete']))
    {
        $i = (int) $_POST['id'];

        deleteUser($users, $i);
    }

    $sucess = false;
    if (isset($_POST['changePassword']))
    {
        $i = $_POST['id'];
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
            $users[$i]->changePassword($password);

            $sucess = true;
        }
    }

    if (isset($_POST['role'])) 
    {
        $roleId = $_POST['role'] ?? null;
        $i = $_POST['id'] ?? null;

        if ($roleId !== null || $i == null) 
        {
            $users[$i]->changeRole($roleId);
        }   
    }

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket support</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link href="assets/style/style.css" rel="stylesheet">
</head>
<body>
    <?php 
    require __DIR__ . '/src/templates/navbar.php';
    
    ?>
    <div class="sm:container livre-or">
        <h1>User list</h1>
        <?php require __DIR__ . '/src/templates/addUser.php'; 
        if ($addUser)
            $users = getAllUser();?>
        <div class="grid">
            <div class="g-col-8">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">id</th>
                            <th scope="col">Username</th>
                            <th scope="col">Role</th>
                            <th scope="col">Delete</th>
                            <th scope="col">Change Password</th>
                        </tr>
                    </thead>
                    <?php
                        $i = 0;
                    ?>
                    <tbody>
                        <?php foreach ($users as $userLigne) { ?>
                            <tr>
                                <th scope="row"><?= $userLigne->getId() ?></th>
                                <td><?= $userLigne->getUsername() ?></td>
                                <?php if($userLigne->getId() != $user->getId()) { ?>
                                <td>
                                    <form method="post" action="managedUser.php">
                                        <select class="form-control" name="role" onchange="this.form.submit()">
                                            <option value="<?= $userLigne->getRole()->getId() ?>"><?= $userLigne->getRole()->getName() ?></option>
                                            <?php foreach($roles as $role) {
                                                if ($role->getId() != $userLigne->getRole()->getId()) {?>
                                                    <option value="<?= $role->getId() ?>"><?= $role->getName() ?></option>
                                            <?php } }?>
                                        </select>
                                        <input type="hidden" name="id" value="<?= $i?>"> 
                                    </form>
                                </td>
                                <td>
                                    <form method="post">
                                        <input type="hidden" name="id" value="<?= $i?>"> 
                                        <button type="submit" class="btn-solid theme-danger" name="delete">Delete</button>
                                    </form>
                                    
                                </td>
                                <td>
                                    <button type="button" class="btn-outline theme-danger" data-bs-toggle="dialog" data-bs-target="#Dialog<?= $i ?>">
                                        Change Password
                                    </button>

                                    <form method="post">
                                        <dialog class="dialog" id="Dialog<?= $i ?>">
                                            <div class="dialog-header">
                                                <h1 class="dialog-title">Change passord for <?= $userLigne->getUsername() ?></h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                                            </div>
                                            <div class="dialog-body">
                                                <input hidden name="id" value="<?= $i ?>">
                                                <div>
                                                    <div>
                                                        <label for="validationDefault01" class="form-label">Password</label>
                                                        <input type="password" name="password" class="form-control" id="validationDefault01" required>
                                                    </div>
                                                    <br>
                                                    <div>
                                                        <label for="validationDefault02" class="form-label">Repeat Password</label>
                                                        <input type="password" name="passwordRepeat" class="form-control" id="validationDefault02" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="dialog-footer">
                                                <button type="button" class="btn-solid theme-secondary" data-bs-dismiss="dialog">Close</button>
                                                <button class="btn-solid theme-danger justify-self-start" type="submit" name="changePassword">Change Password</button>
                                            </div>
                                        </dialog>
                                    </form>
                                </td>
                                <?php }
                                else {?>
                                    <td><?= $userLigne->getRole()->getName() ?></td>
                                    <td></td>
                                    <td></td>
                                <?php }?>
                            </tr>
                        <?php $i++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>
