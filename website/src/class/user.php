<?php
require_once __DIR__ . '/../connexion.php';
require_once __DIR__ . '/role.php';

$adminRole = getRoleByName("admin");
$clientRole = getRoleByName("client");
$technicianRole = getRoleByName("technician");

class User
{
    public function __construct(
        private int $id,
        private string $username,
        private string $password_hash,
        private Role $role,
        private string $datetime
    )
    {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPasswordHash(): string
    {
        return $this->password_hash;
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function getDatetime(): string
    {
        return $this->datetime;
    }

    public function changePassword(string $newPassword)
    {
        global $conn;
        $this->password_hash = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare('UPDATE user SET password_hash = ? WHERE id = ?');
        $stmt->bind_param('ss', $this->password_hash, $this->id);
        $stmt->execute();
        $stmt->close();
    }

    public function changeRole(int $idRole)
    {
        global $conn;
        
        $role = getRoleByID($idRole);
        if($role == NULL)
            die('Role not exist : ' . $idRole); // utile pour repérer une faute de nom de table ou de colonne

        $stmt = $conn->prepare('UPDATE user SET role_id = ? WHERE id = ?');
        $stmt->bind_param('is', $idRole, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->role = $role;
    }

    public function isAdmin(): ?bool
    {
        global $adminRole;
        if ($this->role->getId() == $adminRole->getId())
            return true;
        return false;
    }

    public function isClient(): ?bool
    {
        global $clientRole;
        if ($this->role->getId() == $clientRole->getId())
            return true;
        return false;
    }

    public function isTechnician(): ?bool
    {
        global $technicianRole;
        if ($this->role->getId() == $technicianRole->getId())
            return true;
        return false;
    }
}

function isExistUser(string $username): bool
{
    global $conn;

    $stmt = $conn->prepare('SELECT id FROM user WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $existe = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($existe)
        return true;
    return false;
}

function getUserByUsername(string $username): ?User
{
    global $conn;
    $stmt = $conn->prepare('SELECT id, password_hash, role_id, created_at FROM user WHERE username = ?');
    if ($stmt === false) {
        die('Erreur SQL : ' . $conn->error); // utile pour repérer une faute de nom de table ou de colonne
    }

    $stmt->bind_param('s', $username);   // la variable directement, sans crochets
    $stmt->execute();
    
    $result = $stmt->get_result();  // récupère le résultat de la requête
    $utilisateur = $result->fetch_assoc(); // une ligne sous forme de tableau
    $stmt->close();

    if ($utilisateur == NULL)
        return NULL;

    $user = New User(
        $utilisateur['id'],
        $username,
        $utilisateur['password_hash'],
        getRoleByID($utilisateur['role_id']),
        $utilisateur['created_at']
    );
    return $user;
}

function addUser(string $username, string $password, Role $role)
{
    global $conn;
    if (isExistUser($username))
        return;

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $roleId = (int) $role->getId();

    $stmt = $conn->prepare('INSERT INTO `user` (`id`, `username`, `password_hash`, `role_id`, `created_at`) 
    VALUES (NULL, ?, ?, ?, CURRENT_TIMESTAMP);');
    $stmt->bind_param("ssi", $username, $hash, $roleId);
    $stmt->execute();
    $stmt->close();
}

function getUserByID(int $id): ?User
{
    global $conn;

    $stmt = $conn->prepare('SELECT id, username, password_hash, role_id, created_at FROM user WHERE id = ?');
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $utilisateur = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$utilisateur)
            return null;
    
    $user = new User(
        (int) $utilisateur['id'],
        $utilisateur['username'],
        $utilisateur['password_hash'],
        getRoleByID((int) $utilisateur['role_id']),
        $utilisateur['created_at']);

    return $user;
}

function getAllUser()
{
    global $conn;
    $users = [];

    $stmt = $conn->prepare('SELECT id, username, password_hash, role_id, created_at FROM user');
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    while ($ligne = $result->fetch_assoc())
    {
        $users[] = new User(
            $ligne['id'],
            $ligne['username'],
            $ligne['password_hash'],
            getRoleByID($ligne['role_id']),
            $ligne['created_at']);
    }
    return $users;
}

function getAllWithRole(Role $role)
{
    global $conn;
    $users = [];
    $roleId= $role->getId();

    $stmt = $conn->prepare('SELECT id, username, password_hash, role_id, created_at 
        FROM user
        WHERE role_id = ?');
    $stmt->bind_param("s", $roleId);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    while ($ligne = $result->fetch_assoc())
    {
        $users[] = new User(
            $ligne['id'],
            $ligne['username'],
            $ligne['password_hash'],
            getRoleByID($ligne['role_id']),
            $ligne['created_at']);
    }
    return $users;
}

function getAllTechnician()
{
    return getAllWithRole(getRoleByName("technician"));
}

function deleteUser(array &$users, int $i): User
{
    global $conn;
    if (!isset($users[$i])) {
        throw new OutOfBoundsException("Aucun utilisateur à la position $i.");
    }

    $user = $users[$i];
    $id = $user->getId();

    // Suppression en base de données
    $stmt = $conn->prepare('DELETE FROM user WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    // Suppression dans le tableau
    array_splice($users, $i, 1);

    return $user;
}

?>
