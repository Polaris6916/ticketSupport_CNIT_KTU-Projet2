<?php
    require_once __DIR__ . '/../connexion.php';
    require_once __DIR__ . '/../class/user.php';
    require_once __DIR__ . '/../class/role.php';
    require_once __DIR__ . '/../class/category.php';
    require_once __DIR__ . '/../class/priority.php';
    require_once __DIR__ . '/../class/status.php';
    require_once __DIR__ . '/../class/ticket.php';

    //session_start();
    $user = $_SESSION['user'];
    $addTicket = false;

    if (!isset($_SESSION['connect'])) 
    {
        header('Location: login.php');
    }

    if (!$user->isClient())
        header('Location: index.php');

    $sucess = false;
    $erreur = "";
    if (isset($_POST['add']))
    {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';

        if ($title === '')
        {
            $erreur = "title is missing";
        }
        elseif ($description === '')
        {
            $erreur = "description is missing";
        }
        else
        {
            addTicket($title, $description, $user);
            $sucess = true;
            $addTicket = true;
        }
        
    }
?>
<html>
    <body>
        <br>
        <button type="button" class="btn-solid theme-success" data-bs-toggle="dialog" data-bs-target="#exampleDialog">
            Add new ticket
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
                    <h1 class="dialog-title">Add new ticket</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                </div>
                <div class="dialog-body">
                    <div>
                        <div>
                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" id="title" required>
                        </div>
                        <br>
                        <div class="form-field">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="description"></textarea>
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