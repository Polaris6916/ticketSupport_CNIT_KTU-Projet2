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
    if (!$user->isTechnician())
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

    $tickets = getTechnicianTicket($user, $filterCategory, $filterPriority, $filterStatus, $search);
    if (isset($_POST['reassign']))
    {
        $i = $_POST['id'];
        $tickets[$i]->setReassign(!$tickets[$i]->isReassign());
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
        <?php require __DIR__ . '/src/templates/navbar.php'; ?>
        <div class="sm:container livre-or">
            <h1>My tickets</h1>
            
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
                            <th scope="col">Description</th>
                            <th scope="col">Category</th>
                            <th scope="col">Priority</th>
                            <th scope="col">Status</th>
                            <th scope="col">Conversation</th>
                            <th scope="col">Reassign</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            $i=0;
                            foreach ($tickets as $ticket){?>
                            <tr>
                                <th><?= $ticket->getTitle() ?></th>
                                <td><?= $ticket->getDescription() ?></td>
                                <td><?= $ticket->getCategory()?->getName() ?? "<i>not set</i>" ?></td>
                                <td><?= $ticket->getPriority()?->getName() ?? "<i>not set</i>"?></td>
                                <td><?= $ticket->getStatus()?->getName() ?? "<i>not set</i>" ?></td>
                                <td><a href="/conversation.php?id=<?= $ticket->getId() ?>"><button class="btn-solid theme-primary">Go</button></a></td>
                                <td>
                                    <?php if(!$ticket->isReassign()) {?>
                                        <form method="post">
                                            <button type="submit" name="reassign" class="btn-solid theme-warning" 
                                            <?= $ticket->getStatus()->getId() >= getStatusIdByName("closed") ? "disabled" : "" ?>>
                                                Reassign
                                            </button>
                                            <input type="hidden" name="id" value="<?= $i?>"> 
                                        </form>
                                    <?php }
                                    else { ?>
                                        <form method="post">
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <button class="btn-solid theme-danger" disabled>Reassign In progress</button>
                                                <button type="submit" name="reassign" class="btn-solid theme-danger btn-icon" aria-label="Confirm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
                                                        <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
                                                    </svg>
                                                </button>
                                                <input type="hidden" name="id" value="<?= $i?>"> 
                                            </div>
                                        </form>
                                    <?php }?>
                                </td>
                            </tr>
                        <?php $i++; }?>
                    </tbody>
            </table>
        </div>
    </body>
</html>