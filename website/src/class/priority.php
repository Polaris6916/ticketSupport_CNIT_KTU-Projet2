<?php
require_once __DIR__ . '/../connexion.php';

class Priority
{
    public function __construct
    (
        private int $id,
        private string $name,
        private int $level
    ){}

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getLevel()
    {
        return $this->level;
    }
}

// Chargement automatique de tous les rôles
$prioritys = [];
$stmt = $conn->query("SELECT id, name, level FROM priority");
while ($ligne = $stmt->fetch_assoc()) {
    $prioritys[] = new Priority((int) $ligne['id'], $ligne['name'], $ligne['level']);
}

function isExistPriorityById(int $id): bool
{
    $priority = getPriorityByID($id);
    if ($priority == NULL)
        return false;
    return true;
}

function getPriorityByID(int $id): ?Priority{
    global $prioritys;
    foreach ($prioritys as $priority) {
        if ($priority->getId() === $id) {
            return $priority;
        }
    }
    return null;
}

function getPriorityByName(string $name): ?Priority {
    global $prioritys;
    foreach ($prioritys as $priority) {
        if ($priority->getName() === $name) {
            return $priority;
        }
    }
    return null; // aucun rôle trouvé
}

function getPriorityByLevel(int $level): ?Priority {
    global $prioritys;
    foreach ($prioritys as $priority) {
        if ($priority->getName() === $level) {
            return $priority;
        }
    }
    return null; // aucun rôle trouvé
}

function getPriorityNameByLevel(int $level): ?string {
    global $prioritys;
    foreach ($prioritys as $priority) {
        if ($priority->getId() === $level) {
            return $priority->getName();
        }
    }
    return null;
}

function getPriorityLevelByName(string $name): ?int {
    global $prioritys;
    foreach ($prioritys as $priority) {
        if ($priority->getName() === $name) {
            return $priority->getLevel();
        }
    }
    return null; // aucun rôle trouvé
}

?>