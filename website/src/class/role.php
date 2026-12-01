<?php
require_once __DIR__ . '/../connexion.php';
class Role {
    private int $id;
    private string $name;

    public function __construct(int $id, string $name) 
    {
        $this->id = $id;
        $this->name = $name;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }
}

// Chargement automatique de tous les rôles
$roles = [];
$stmt = $conn->query("SELECT id, name FROM role");
while ($ligne = $stmt->fetch_assoc()) {
    $roles[] = new Role((int) $ligne['id'], $ligne['name']);
}

function isExistById(int $id): bool
{
    $role = getRoleByID($id);
    if ($role == NULL)
        return false;
    return true;
}

function getRoleByID(int $id): ?Role{
    global $roles;
    foreach ($roles as $role) {
        if ($role->getId() === $id) {
            return $role;
        }
    }
    return null;
}

function getRoleByName(string $name): ?Role {
    global $roles;
    foreach ($roles as $role) {
        if ($role->getName() === $name) {
            return $role;
        }
    }
    return null; // aucun rôle trouvé
}

function getRoleNameById(int $id): ?string {
    global $roles;
    foreach ($roles as $role) {
        if ($role->getId() === $id) {
            return $role->getName();
        }
    }
    return null;
}

function getRoleIdByName(string $name): ?int {
    global $roles;
    foreach ($roles as $role) {
        if ($role->getName() === $name) {
            return $role->getId();
        }
    }
    return null; // aucun rôle trouvé
}