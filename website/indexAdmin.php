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
    if (!$user->isAdmin())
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

    $tickets = getAllTicket($filterCategory, $filterPriority, $filterStatus, $search);

    if (isset($_POST['categoryS'])) 
    {
        $categoryId = $_POST['categoryS'] ?? null;
        $i = $_POST['id'] ?? null;

        if ($categoryId !== null || $i == null) 
        {
            $tickets[$i]->changeCategory($categoryId);
        }   
    }

    if (isset($_POST['priorityS'])) 
    {
        $priorityId = $_POST['priorityS'] ?? null;
        $i = $_POST['id'] ?? null;

        if ($priorityId !== null || $i == null) 
        {
            $tickets[$i]->changePriority($priorityId);
        }   
    }
    if (isset($_POST['technician'])) 
    {
        $technicianId = $_POST['technician'] ?? null;
        $i = $_POST['id'] ?? null;

        if ($technicianId !== null || $i == null) 
        {
            $tickets[$i]->changeTechnician($technicianId);
        }   
    }

    if (isset($_POST['closed']))
    {
        $idAssigned = getStatusIdByName("resolved");
        $i = (int) $_POST['id'];
        if ($idAssigned == $tickets[$i]->getStatus()->getId())
        {
            $tickets[$i]->setStatus(getStatusByName("closed"));
        }
        else
        {
            $tickets[$i]->setStatus(getStatusByName("resolved"));
        }

        if ($tickets[$i]->isReassign())
        {
            $tickets[$i]->setReassign(false);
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
        <?php require __DIR__ . '/src/templates/navbar.php'; ?>
        <div class="sm:container livre-or">
            <h1>Tickets</h1>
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
                            <th scope="col">Status</th>
                            <th scope="col">Technician</th>
                            <th scope="col">Category</th>
                            <th scope="col">Priority</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            $i = 0;
                        ?>
                        <?php foreach ($tickets as $ticket){?>
                            <tr>
                                <th><?= $ticket->getTitle() ?></th>
                                <td><?= $ticket->getDescription() ?></td>
                                <td>
                                    <?php if ($ticket->getStatus()?->getid() >= getStatusIdByName("resolved")) {?>
                                        <?php if($ticket->getStatus()?->getid() == getStatusIdByName("resolved")) {?>
                                            <form method="post">
                                                <button type="submit" name="closed" class="btn-solid theme-warning">resolved</button>
                                                <input type="hidden" name="id" value="<?= $i?>"> 
                                            </form>
                                        <?php }
                                        else { ?>
                                            <form method="post">
                                                <div class="btn-group" role="group" aria-label="Basic example">
                                                    <button class="btn-solid theme-danger" disabled>Closed</button>
                                                    <button type="submit" name="closed" class="btn-solid theme-danger btn-icon" aria-label="Confirm">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
                                                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
                                                        </svg>
                                                    </button>
                                                    <input type="hidden" name="id" value="<?= $i?>"> 
                                                </div>
                                            </form>
                                        <?php }?>
                                    <?php } else { ?>
                                    <?= $ticket->getStatus()?->getName() ?? "<i>not set</i>" ?></td>
                                    <?php } ?>
                                <td>
                                    <?php if($ticket->getTechnician() != NULL && !$ticket->isReassign()) {?>
                                        <?= $ticket->getTechnician()->getUsername() ?>
                                    <?php }
                                        else {?>
                                        <form method="post">
                                            <select class="form-control" name="technician" onchange="this.form.submit()">
                                                <option value="<?= $ticket->getTechnician()?->getId() ?? "" ?>"><?= $ticket->getTechnician()?->getUsername() ?? "" ?></option>
                                                <?php
                                                    $technicians = getAllTechnician(); 
                                                    foreach ($technicians as $technician) {
                                                    if ($technician->getId() != ($ticket->getTechnician()?->getId() ?? -1)) {?>
                                                        <option value="<?= $technician->getId() ?>"><?= $technician->getUsername() ?></option>
                                                <?php } }?>
                                            </select>
                                            <input type="hidden" name="id" value="<?= $i?>"> 
                                        </form>
                                    <?php }?>
                                </td>
                                <td>
                                    <form method="post">
                                        <select class="form-control" name="categoryS" onchange="this.form.submit()">
                                            <option value="<?= $ticket->getCategory()?->getId() ?? "" ?>"><?= $ticket->getCategory()?->getName() ?? "" ?></option>
                                            <?php foreach($categorys as $category) {
                                                if ($category->getId() != ($ticket->getCategory()?->getId() ?? -1)) {?>
                                                    <option value="<?= $category->getId() ?>"><?= $category->getName() ?></option>
                                            <?php } }?>
                                        </select>
                                        <input type="hidden" name="id" value="<?= $i?>"> 
                                    </form>
                                </td>
                                <td>
                                    <form method="post">
                                        <select class="form-control" name="priorityS" onchange="this.form.submit()">
                                            <option value="<?= $ticket->getPriority()?->getId() ?? "" ?>"><?= $ticket->getPriority()?->getName() ?? "" ?></option>
                                            <?php foreach($prioritys as $priority) {
                                                if ($priority->getId() != ($ticket->getPriority()?->getId() ?? -1)) {?>
                                                    <option value="<?= $priority->getId() ?>"><?= $priority->getName() ?></option>
                                            <?php } }?>
                                        </select>
                                        <input type="hidden" name="id" value="<?= $i?>"> 
                                    </form>
                                </td>
                            </tr>
                        <?php $i++; }?>
                    </tbody>
            </table>
        </div>
    </body>
</html>