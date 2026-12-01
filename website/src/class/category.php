<?php
require_once __DIR__ . '/../connexion.php';

class Category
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
$categorys = [];
$stmt = $conn->query("SELECT id, name FROM category");
while ($ligne = $stmt->fetch_assoc()) {
    $categorys[] = new Category((int) $ligne['id'], $ligne['name']);
}

function isExistCategoryById(int $id): bool
{
    $category = getcategoryByID($id);
    if ($category == NULL)
        return false;
    return true;
}

function getCategoryByID(int $id): ?Category{
    global $categorys;
    foreach ($categorys as $category) {
        if ($category->getId() === $id) {
            return $category;
        }
    }
    return null;
}

function getCategoryByName(string $name): ?Category {
    global $categorys;
    foreach ($categorys as $category) {
        if ($category->getName() === $name) {
            return $category;
        }
    }
    return null; // aucun rôle trouvé
}

function getCategoryNameById(int $id): ?string {
    global $categorys;
    foreach ($categorys as $category) {
        if ($category->getId() === $id) {
            return $category->getName();
        }
    }
    return null;
}

function getCategoryIdByName(string $name): ?int {
    global $categorys;
    foreach ($categorys as $category) {
        if ($category->getName() === $name) {
            return $category->getId();
        }
    }
    return null; // aucun rôle trouvé
}

?>