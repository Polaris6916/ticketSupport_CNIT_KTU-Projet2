<?php
    require_once __DIR__ . '/src/connexion.php';
    require_once __DIR__ . '/src/class/user.php';
    require_once __DIR__ . '/src/class/role.php';
    require_once __DIR__ . '/src/class/category.php';
    require_once __DIR__ . '/src/class/priority.php';
    require_once __DIR__ . '/src/class/status.php';
    require_once __DIR__ . '/src/class/ticket.php';
    
    session_start();
    $user = $_SESSION['user'] ?? null;

    if (!isset($_SESSION['connect'])) 
    {
        header('Location: login.php');
        exit;
    }
    if ($user->isClient())
    {
        header('Location: indexClient.php');
        exit;
    }
    if ($user->isTechnician())
    {
        header('Location: indexTechnician.php');
        exit;
    }
    if ($user->isAdmin())
    {
        header('Location: indexAdmin.php');
        exit;
    }
?>