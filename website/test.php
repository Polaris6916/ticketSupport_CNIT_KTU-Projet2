<?php
require_once __DIR__ . '/src/connexion.php';
require_once __DIR__ . '/src/class/user.php';
require_once __DIR__ . '/src/class/ticket.php';
require_once __DIR__ . '/src/class/comment.php';

$user = getUserByID(21);
$tickets = getClientTicket($user);
$conversation = new Conversation($tickets[1]);
$conversation->getAllMessage();
$u = 0;



?>