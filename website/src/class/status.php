<?php
require_once __DIR__ . '/../connexion.php';

class Status
{
    public function __construct
    (
        private int $id,
        private string $name
    ){}

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }
}

// Chargement automatique de tous les rôles
$statuss = [];
$stmt = $conn->query("SELECT id, name FROM status");
while ($ligne = $stmt->fetch_assoc()) {
    $statuss[] = new Status((int) $ligne['id'], $ligne['name']);
}

function isExistStatusById(int $id): bool
{
    $status = getStatusByID($id);
    if ($status == NULL)
        return false;
    return true;
}

function getStatusByID(int $id): ?Status{
    global $statuss;
    foreach ($statuss as $status) {
        if ($status->getId() === $id) {
            return $status;
        }
    }
    return null;
}

function getStatusByName(string $name): ?Status {
    global $statuss;
    foreach ($statuss as $status) {
        if ($status->getName() === $name) {
            return $status;
        }
    }
    return null; // aucun rôle trouvé
}

function getStatusNameById(int $id): ?string {
    global $statuss;
    foreach ($statuss as $status) {
        if ($status->getId() === $id) {
            return $status->getName();
        }
    }
    return null;
}

function getStatusIdByName(string $name): ?int {
    global $statuss;
    foreach ($statuss as $status) {
        if ($status->getName() === $name) {
            return $status->getId();
        }
    }
    return null; // aucun rôle trouvé
}

?>