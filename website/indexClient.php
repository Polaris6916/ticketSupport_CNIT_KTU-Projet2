<?php
    require_once __DIR__ . '/src/connexion.php';
    require_once __DIR__ . '/src/class/user.php';
    require_once __DIR__ . '/src/class/role.php';
    require_once __DIR__ . '/src/class/category.php';
    require_once __DIR__ . '/src/class/priority.php';
    require_once __DIR__ . '/src/class/status.php';
    require_once __DIR__ . '/src/class/ticket.php';
    
    session_start();
    $user = $_SESSION['user'];

    if (!isset($_SESSION['connect'])) 
    {
        header('Location: login.php');
        exit;
    }
    if (!$user->isClient())
    {
        header('Location: login.php');
        exit;
    }

    $filterCategory = null;
    $filterPriority = null;
    $filterStatus = null;
    $search ="";

    if (!empty($_POST['category'])) {
        if ($_POST['category'] !== "")
            $filterCategory = getCategoryByID($_POST['category']);
    }
    if (!empty($_POST['priority'])) {
        if ($_POST['priority'] !== "")
            $filterPriority = getPriorityByID($_POST['priority']);
    }
    if (!empty($_POST['status'])) {
        if ($_POST['status'] !== "")
            $filterStatus = getStatusByID($_POST['status']);
    }

    if(isset($_POST['search']))
    {
        $search = $_POST['search'];
    }
    
    $tickets = getClientTicket($user, $filterCategory, $filterPriority, $filterStatus, $search);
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
        <?php require __DIR__ . '/src/templates/navbar.php'; ?>
        <div class="sm:container livre-or">
            <h1>My tickets</h1>
            <?php require_once __DIR__ . '/src/templates/addTicket.php';
            if ($addTicket)
                $tickets = getClientTicket($user, null, null, null, "");?>

            <div class="mb-3">
                <form method="post" class="row g-2 align-items-end mb-3">
                    <div class="col-12 col-lg-4">
                        <label for="search" class="form-label mb-1">Search</label>
                        <input
                            type="text"
                            id="search"
                            class="form-control"
                            name="search"
                            value="<?= htmlspecialchars($search) ?>"
                            placeholder="Search..."
                        >
                    </div>

                    <?php
                    $filters = [
                        'category' => ['Category', $categorys, $filterCategory],
                        'priority' => ['Priority', $prioritys, $filterPriority],
                        'status' => ['Status', $statuss, $filterStatus],
                    ];
                    ?>

                    <?php foreach ($filters as $name => [$label, $items, $selected]): ?>
                        <div class="col-4 col-lg-2">
                            <label for="<?= $name ?>" class="form-label mb-1">
                                <?= $label ?>
                            </label>

                            <select
                                class="form-control"
                                id="<?= $name ?>"
                                name="<?= $name ?>"
                                onchange="this.form.submit()"
                            >
                                <option value="<?= $selected?->getId() ?? '' ?>">
                                    <?= htmlspecialchars($selected?->getName() ?? '') ?>
                                </option>

                                <?php foreach ($items as $item): ?>
                                    <?php if ($item->getId() != ($selected?->getId() ?? -1)): ?>
                                        <option value="<?= $item->getId() ?>">
                                            <?= htmlspecialchars($item->getName()) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <?php if ($selected !== null): ?>
                                    <option value=""><i>Clear</i></option>
                                <?php endif; ?>
                            </select>
                        </div>
                    <?php endforeach; ?>

                    <div>
                        <button
                            class="btn btn-primary"
                            type="submit"
                            name="searchButton"
                        >
                            Search
                        </button>
                    </div>

                </form>
            </div>

            <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">Title</th>
                            <th scope="col">Category</th>
                            <th scope="col">Priority</th>
                            <th scope="col">Status</th>
                            <th scope="col">Conversation</th>
                            <th scope="col">Description</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($tickets as $ticket){?>
                            <tr>
                                <th><?= $ticket->getTitle() ?></th>
                                <td><?= $ticket->getCategory()?->getName() ?? "<i>not set</i>" ?></td>
                                <td><?= $ticket->getPriority()?->getName() ?? "<i>not set</i>"?></td>
                                <td><?= $ticket->getStatus()?->getName() ?? "<i>not set</i>" ?></td>
                                <td><a href="/conversation.php?id=<?= $ticket->getId() ?>"><button class="btn-solid theme-primary">Go</button></td></a>
                                <td><?= $ticket->getDescription() ?></td>
                            </tr>
                        <?php }?>
                    </tbody>
            </table>
        </div>
    </body>
</html>