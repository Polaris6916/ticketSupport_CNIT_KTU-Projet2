<?php
    require_once __DIR__ . '/src/connexion.php';
    require_once __DIR__ . '/src/class/user.php';
    require_once __DIR__ . '/src/class/role.php';
    require_once __DIR__ . '/src/class/category.php';
    require_once __DIR__ . '/src/class/priority.php';
    require_once __DIR__ . '/src/class/status.php';
    require_once __DIR__ . '/src/class/ticket.php';
    require_once __DIR__ . '/src/class/comment.php';
    require_once __DIR__ . '/src/class/attachments.php';
    
    session_start();
    $user = $_SESSION['user'] ?? null;

    if (!isset($_SESSION['connect'])) 
    {
        header('Location: login.php');
        exit;
    }
    if ($user->isAdmin())
    {
        header('Location: index.php');
        exit;
    }
    if(!isset($_GET['id']))
    {
        header('Location: index.php');
        exit;
    }
    $id = (int) $_GET['id'];
    if (!isTicketUser($user, $id))
    {
        header('Location: index.php');
        exit;
    }

    $dossierUpload = __DIR__ . '/uploads/';

    $typesAutorises = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'application/pdf' => 'pdf',
    ];
    $tailleMax = 2 * 1024 * 1024;
    $urlUpload = '/uploads/';

    $ticket = getTicketId($id);
    $conversation = new Conversation($ticket);
    $conversation->getAllMessage();
    
    $myRole = $user->getRole();
    if ($user->isClient())
        $otherRole = $technicianRole;
    else
        $otherRole = $clientRole;

    if (isset($_POST['messagePost']))
    {
        $message = $_POST['message'];

        if ($user->isTechnician() && $conversation->getLenghtTechnician() < 1)
        {
            $ticket->setStatus(getStatusByName("in_progress"));
        }

        $attachments = [];
        $erreurs = [];

        if (isset($_FILES['file']))
        {
            $nbFichiers = count($_FILES['file']['name']);

            for ($i = 0; $i < $nbFichiers; $i++)
            {
                $error = $_FILES['file']['error'][$i];

                if ($error === UPLOAD_ERR_NO_FILE)
                {
                    continue;
                }

                $name = $_FILES['file']['name'][$i];

                if ($error !== UPLOAD_ERR_OK)
                {
                    $erreurs[] = "$name : erreur lors de l'envoi (code $error).";
                    continue;
                }

                $tmpName = $_FILES['file']['tmp_name'][$i];
                $size    = $_FILES['file']['size'][$i];

                if ($size > $tailleMax)
                {
                    $erreurs[] = "$name : fichier trop volumineux (2 Mo maximum).";
                    continue;
                }

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $typeMime = $finfo->file($tmpName);

                if (!array_key_exists($typeMime, $typesAutorises))
                {
                    $erreurs[] = "$name : type de fichier non autorisé ($typeMime).";
                    continue;
                }

                $extension   = $typesAutorises[$typeMime];
                $nomFinal    = bin2hex(random_bytes(16)) . '.' . $extension;
                $storedFinal = $dossierUpload . $nomFinal;

                if (move_uploaded_file($tmpName, $storedFinal))
                {
                    $attachments[] = new Attachment(
                        $name,
                        $storedFinal,
                        $size,
                        new Datetime()
                    );
                }
                else
                {
                    $erreurs[] = "$name : enregistrement impossible.";
                }
            }
        }

        $conversation->addComment($message, $user, $attachments);

        if (!empty($erreurs))
        {
            $erreur = implode("\n", $erreurs);
        }
    }

    if (isset($_POST['reassign']))
    {
        $conversation->getTicket()->setReassign(!$conversation->getTicket()->isReassign());
    }
    if (isset($_POST['resolved']))
    {
        $status = $conversation->getTicket()->getStatus();

        if ($status->getId() == getStatusIdByName("resolved"))
            $conversation->getTicket()->setStatus(getStatusByName("in_progress"));
        elseif ($status->getId() == getStatusIdByName("in_progress"))
            $conversation->getTicket()->setStatus(getStatusByName("resolved"));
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
            <h1>Conversation - <?= $conversation->getTicket()->getTitle() ?></h1>

            <div class="d-flex flex-nowrap gap-2">
                <a href="/"><button class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8m15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-4.5-.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z"/>
                    </svg>
                    Go back
                </button></a>
                <?php
                    $statusId = $conversation->getTicket()->getStatus()->getId();

                    if ($myRole->getId() == $clientRole->getId()) {?>
                    <?php
                    $idAssigned = getStatusIdByName("assigned");
                    if ( $statusId >= getStatusIdByName("resolved")) {?>
                        <form method="post">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button class="btn-solid theme-danger" disabled>resolved</button>
                                <button type="submit" name="resolved" class="btn-solid theme-danger btn-icon" aria-label="Confirm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
                                        <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    <?php } 
                    else { ?>
                        <form method="post">
                            <button type="submit" name="resolved" class="btn-solid theme-warning" 
                            <?= $statusId <= $idAssigned  ? "disabled" : "" ?>>
                                in progress
                            </button>
                        </form>
                    <?php }?>
                <?php } 
                else {?>
                    <?php if(!$conversation->getTicket()->isReassign()) {?>
                        <form method="post">
                            <button type="submit" name="reassign" class="btn-solid theme-warning"
                             <?= $statusId >= getStatusIdByName("closed") ? "disabled" : "" ?>>
                                Reassign
                            </button>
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
                            </div>
                        </form>
                    <?php }?>
                    <?php if($statusId >= getStatusIdByName("resolved")){ ?>
                        <button type="button" class="theme-success btn-solid">
                            Resolved
                        </button> 
                    <?php } ?>
                <?php }?>
            </div>
            
            <div class="d-flex flex-column gap-2 mx-auto p-3" style="max-width: 800px;">
                <?php
                $totalMessages = $conversation->getLenght();

                for ($i = 0; $i < $totalMessages; $i++):
                    $comment     = $conversation->getCommentId($i);
                    $attachments = $comment->getAttachments();
                    
                    $isMine      = $comment->getAuthor()->getRole()->getId() == $myRole->getId();
                    $alignClass = $isMine ? 'justify-content-end' : 'justify-content-start';
                    $linkClass = $isMine
                        ? 'btn btn-sm btn-light text-primary'
                        : 'btn btn-sm btn-outline-light';
                ?>
                    <div class="d-flex <?= $alignClass ?>">
                        <div class="p-2 px-3 rounded-4 shadow-sm mw-75 <?= $isMine ? 'bg-primary text-white' : 'bg-secondary text-white' ?>">

                            <?php if (!empty($comment->getContent())): ?>
                                <div><?= nl2br(htmlspecialchars($comment->getContent())) ?></div>
                            <?php endif; ?>

                            <?php if (!empty($attachments)): ?>
                                <ul class="list-unstyled mt-2 mb-0">
                                    <?php foreach ($attachments as $attachment):
                                        $rawName   = $attachment->getOriginalName();
                                        $safeName  = htmlspecialchars($rawName);
                                        $fileUrl   = $urlUpload . rawurlencode(basename($attachment->getStoredPath()));
                                        $extension = strtolower(pathinfo($rawName, PATHINFO_EXTENSION));
                                    ?>
                                        <li class="mb-1">
                                            <?php if (in_array($extension, ['jpg', 'jpeg', 'png'], true)): ?>
                                                <a href="<?= htmlspecialchars($fileUrl) ?>" target="_blank">
                                                    <img src="<?= htmlspecialchars($fileUrl) ?>" alt="<?= $safeName ?>"
                                                        class="img-fluid rounded" style="max-width: 200px;">
                                                </a>
                                                <br>
                                            <?php endif; ?>

                                            <a href="<?= htmlspecialchars($fileUrl) ?>" 
                                                download="<?= $safeName ?>"
                                                class="<?= $linkClass ?> text-start text-truncate"
                                                style="max-width: 200px;">
                                                <i class="bi bi-paperclip me-1"></i><?= $safeName ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <div class="mx-auto p-3" style="max-width: 800px;">
                <?php
                    $disabled = "";
                    $statusId = $ticket->getStatus()->getId();
                    if ($user->isTechnician() && ($ticket->isReassign() || $statusId == getStatusIdByName("closed")))
                        $disabled = "disabled";
                    $idResolved = getStatusIdByName("resolved");
                    if ($user->isClient() && $statusId >= $idResolved)
                        $disabled = "disabled";
                ?>
                <form method="post" class="d-flex flex-column gap-2 w-100" enctype="multipart/form-data">
                    <div class="form-field w-100">
                        <label for="formFileMultiple" class="form-label">Multiple files input example</label>
                        <input class="form-control w-100" type="file" name="file[]" id="file" accept=".jpg,.jpeg,.png,.pdf" multiple <?= $disabled ?>>
                    </div>
                    <div class="form-message d-flex gap-2 w-100">
                        <input type="text" name="message" class="form-control flex-grow-1" placeholder="write a message..." autocomplete="off" <?= $disabled ?>>
                        <button class="btn btn-primary rounded-pill px-4 flex-shrink-0" type="submit" name="messagePost" <?= $disabled ?>>Send</button>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>