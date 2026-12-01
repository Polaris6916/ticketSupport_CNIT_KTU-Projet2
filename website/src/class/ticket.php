<?php
require_once __DIR__ . '/../connexion.php';
require_once __DIR__ . '/category.php';
require_once __DIR__ . '/priority.php';
require_once __DIR__ . '/role.php';
require_once __DIR__ . '/status.php';
require_once __DIR__ . '/user.php';

class Ticket
{
    private int $id;
    private string $title;
    private string $description;

    private ?Category $category = null;
    private ?Priority $priority = null;
    private Status $status;

    private User $client;
    private ?User $technician= null;

    private bool $reassign;

    private string $created_at;
    private string $updated_at;
    private ?string $resolved_at = null;

    public function __construct(
        int $id,
        string $title,
        string $description,
        Status $status,
        User $client,
        bool $reassign,
        string $created_at,
        string $updated_at,
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->status = $status;
        $this->client = $client;
        $this->reassign = $reassign;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function getPriority(): ?Priority
    {
        return $this->priority;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getClient(): User
    {
        return $this->client;
    }

    public function getTechnician(): ?User
    {
        return $this->technician;
    }

    public function isReassign(): bool
    {
        return $this->reassign;
    }

    public function getCreatedAt(): string
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): string
    {
        return $this->updated_at;
    }

    public function getResolvedAt(): ?string
    {
        return $this->resolved_at;
    }

    public function setCategory(Category $category)
    {
        $this->category = $category;
    }

    public function setPriority(Priority $priority)
    {
        $this->priority = $priority;
    }

    public function setTechnician(User $technician)
    {
        $this->technician = $technician;
    }

    public function setResolved_at(string $resolved_at)
    {
        $this->resolved_at = $resolved_at;
    }

    public function setReassign(bool $reassign)
    {
        global $conn;
        
        $stmt = $conn->prepare('UPDATE ticket SET reassign_requested = ? WHERE id = ?');
        $stmt->bind_param('is', $reassign, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->reassign = $reassign;
    }

    public function setStatus(Status $status)
    {
        global $conn;

        $idStatue = $status->getId();

        $stmt = $conn->prepare('UPDATE ticket SET status_id = ? WHERE id = ?');
        $stmt->bind_param('is', $idStatue, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->status = $status;
    }

    public function changeCategory(int $idCategory)
    {
        global $conn;
        
        $category = getCategoryByID($idCategory);
        if($category == NULL)
            die('Category not exist : ' . $idCategory);

        $stmt = $conn->prepare('UPDATE ticket SET category_id = ? WHERE id = ?');
        $stmt->bind_param('is', $idCategory, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->category = $category;
    }

    public function changePriority(int $idPriority)
    {
        global $conn;
        
        $priority = getPriorityByID($idPriority);
        if($priority == NULL)
            die('Priority not exist : ' . $idPriority);
        $stmt = $conn->prepare('UPDATE ticket SET priority_id = ? WHERE id = ?');
        $stmt->bind_param('is', $idPriority, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->priority = $priority;
    }

    public function changeTechnician(int $idTechnician)
    {
        global $conn;
        $status = getStatusByName("assigned");
        $statusId = $status->getId();
        
        $technician = getUserByID($idTechnician);
        if($technician == NULL)
            die('Technician not exist : ' . $technician);
        if(!$technician->isTechnician())
            die('user is not technician');

        $stmt = $conn->prepare('UPDATE ticket 
            SET technician_id = ?, status_id = ?,  reassign_requested = 0 WHERE id = ?');
        $stmt->bind_param('iis', $idTechnician, $statusId, $this->id);
        $stmt->execute();
        $stmt->close();

        $this->technician = $technician;
        $this->status = $status;
        $this->reassign = false;
    }
}

function getAllTicket(?Category $category = null, ?Priority $priority = null, ?Status $status = null, ?string $search = null)
{
    global $conn;
    $tickets = [];

    $sql = 'SELECT id, title, description, category_id, priority_id, status_id, client_id, technician_id, reassign_requested, created_at, updated_at, resolved_at
            FROM ticket';

    $conditions = [];
    $types  = '';
    $params = [];

    // Un filtre est actif seulement s'il contient un identifiant valide (> 0)
    $categoryId = ($category instanceof Category) ? (int) $category->getId() : 0;
    if ($categoryId > 0) {
        $conditions[] = 'category_id = ?';
        $types .= 'i';
        $params[] = $categoryId;
    }

    $priorityId = ($priority instanceof Priority) ? (int) $priority->getId() : 0;
    if ($priorityId > 0) {
        $conditions[] = 'priority_id = ?';
        $types .= 'i';
        $params[] = $priorityId;
    }

    $statusId = ($status instanceof Status) ? (int) $status->getId() : 0;
    if ($statusId > 0) {
        $conditions[] = 'status_id = ?';
        $types .= 'i';
        $params[] = $statusId;
    }

    $search = trim((string) $search);
    if ($search !== '') {
        $conditions[] = 'title LIKE ?';
        $types .= 's';
        $params[] = '%' . addcslashes($search, '%_\\') . '%';
    }

    if (!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY reassign_requested, status_id, priority_id';

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    while ($ligne = $result->fetch_assoc()) {
        $ticket = new Ticket(
            (int) $ligne['id'],
            $ligne['title'],
            $ligne['description'],
            getStatusByID((int) $ligne['status_id']),
            getUserByID((int) $ligne['client_id']),
            (bool) $ligne['reassign_requested'],
            $ligne['created_at'],
            $ligne['updated_at'],
        );
        $tickets[] = $ticket;

        $ticketCategory = getCategoryByID((int) $ligne['category_id']);
        if ($ticketCategory)
            $ticket->setCategory($ticketCategory);

        $ticketPriority = getPriorityByID((int) $ligne['priority_id']);
        if ($ticketPriority)
            $ticket->setPriority($ticketPriority);

        $technician = getUserByID((int) $ligne['technician_id']);
        if ($technician)
            $ticket->setTechnician($technician);

        $resolved_at = $ligne['resolved_at'];
        if ($resolved_at != '')
            $ticket->setResolved_at($resolved_at);
    }

    return $tickets;
}

function addTicket(string $title, string $description, User $client)
{
    global $conn;

    $idClient = $client->getId();

    $stmt = $conn->prepare('INSERT INTO `ticket` (`id`, `title`, `description`, `category_id`, `priority_id`, `status_id`, `client_id`, `technician_id`, `reassign_requested`, `created_at`, `updated_at`, `resolved_at`) 
        VALUES (NULL, ?, ?, NULL, NULL, 1, ?, NULL, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, NULL);');
    $stmt->bind_param("ssi", $title, $description, $idClient);
    $stmt->execute();
    $stmt->close();
}

function getClientTicket(User $client, ?Category $category, ?Priority $priority, ?Status $status, String $search)
{
    global $conn;
    $tickets = [];

    $sql = 'SELECT id, title, description, category_id, priority_id, status_id, client_id, technician_id, reassign_requested, created_at, updated_at, resolved_at
            FROM ticket
            WHERE client_id = ?';
    $types  = 'i';
    $params = [$client->getId()];

    if ($category !== null) {
        $sql .= ' AND category_id = ?';
        $types .= 'i';
        $params[] = $category->getId();
    }

    if ($priority !== null) {
        $sql .= ' AND priority_id = ?';
        $types .= 'i';
        $params[] = $priority->getId();
    }

    if ($status !== null) {
        $sql .= ' AND status_id = ?';
        $types .= 'i';
        $params[] = $status->getId();
    }
    
    if ($search !== '') {
        $sql .= ' AND title LIKE ?';
        $types .= 's';
        $params[] = '%' . $search . '%';
    }

    $sql .= ' ORDER BY reassign_requested, status_id, priority_id';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    while ($ligne = $result->fetch_assoc())
    {
        $ticket = new Ticket(
            (int) $ligne['id'],
            $ligne['title'],
            $ligne['description'],
            getStatusByID((int) $ligne['status_id']),
            getUserByID((int) $ligne['client_id']),
            (bool) $ligne['reassign_requested'],
            $ligne['created_at'],
            $ligne['updated_at'],
        );
        $tickets[] = $ticket; 

        $category = getCategoryByID((int) $ligne['category_id']);
        if ($category)
            $ticket->setCategory($category);

        $priority = getPriorityByID((int) $ligne['priority_id']);
        if ($priority)
            $ticket->setPriority($priority);

        $technician = getUserByID((int) $ligne['technician_id']);
        if ($technician)
            $ticket->setTechnician($technician);
        
        $resolved_at = $ligne['resolved_at'];
        if ($resolved_at != '')
            $ticket->setResolved_at($resolved_at);
    }
    return $tickets;
}

function getTechnicianTicket(User $technician, ?Category $category, ?Priority $priority, ?Status $status, String $search)
{
    global $conn;
    $tickets = [];

    $sql = 'SELECT id, title, description, category_id, priority_id, status_id, client_id, technician_id, reassign_requested, created_at, updated_at, resolved_at
            FROM ticket
            WHERE technician_id = ?';
    $types  = 'i';
    $params = [$technician->getId()];

    if ($category !== null) {
        $sql .= ' AND category_id = ?';
        $types .= 'i';
        $params[] = $category->getId();
    }

    if ($priority !== null) {
        $sql .= ' AND priority_id = ?';
        $types .= 'i';
        $params[] = $priority->getId();
    }

    if ($status !== null) {
        $sql .= ' AND status_id = ?';
        $types .= 'i';
        $params[] = $status->getId();
    }
    
    if ($search !== '') {
        $sql .= ' AND title LIKE ?';
        $types .= 's';
        $params[] = '%' . $search . '%';
    }

    $sql .= ' ORDER BY reassign_requested, status_id, priority_id';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    while ($ligne = $result->fetch_assoc())
    {
        $ticket = new Ticket(
            (int) $ligne['id'],
            $ligne['title'],
            $ligne['description'],
            getStatusByID((int) $ligne['status_id']),
            getUserByID((int) $ligne['client_id']),
            (bool) $ligne['reassign_requested'],
            $ligne['created_at'],
            $ligne['updated_at'],
        );
        $tickets[] = $ticket; 

        $category = getCategoryByID((int) $ligne['category_id']);
        if ($category)
            $ticket->setCategory($category);

        $priority = getPriorityByID((int) $ligne['priority_id']);
        if ($priority)
            $ticket->setPriority($priority);

        $technician = getUserByID((int) $ligne['technician_id']);
        if ($technician)
            $ticket->setTechnician($technician);
        
        $resolved_at = $ligne['resolved_at'];
        if ($resolved_at != '')
            $ticket->setResolved_at($resolved_at);
    }
    return $tickets;
}

function getTicketId(int $idTicket): Ticket
{
    global $conn;

    $stmt = $conn->prepare(
        'SELECT id, title, description, category_id, priority_id, status_id, client_id, technician_id, 	reassign_requested, created_at, updated_at, resolved_at 
        FROM ticket
        WHERE id = ?');
    $stmt->bind_param("s", $idTicket);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    $ligne = $result->fetch_assoc();

    $ticket = new Ticket(
        (int) $ligne['id'],
        $ligne['title'],
        $ligne['description'],
        getStatusByID((int) $ligne['status_id']),
        getUserByID((int) $ligne['client_id']),
        (bool) $ligne['reassign_requested'],
        $ligne['created_at'],
        $ligne['updated_at'],
    );

    $category = getCategoryByID((int) $ligne['category_id']);
    if ($category)
        $ticket->setCategory($category);

    $priority = getPriorityByID((int) $ligne['priority_id']);
    if ($priority)
        $ticket->setPriority($priority);

    $technician = getUserByID((int) $ligne['technician_id']);
    if ($technician)
        $ticket->setTechnician($technician);
    
    $resolved_at = $ligne['resolved_at'];
    if ($resolved_at != '')
        $ticket->setResolved_at($resolved_at);

    return $ticket;
}

function isTicketUser(User $user, int $idTicket):bool
{
    global $clientRole;
    if ($user->getRole()->getId() == $clientRole->getId())
        return isTicketClient($user, $idTicket);
    return isTicketTechnician($user, $idTicket);
}

function isTicketClient(User $user, int $idTicket): bool
{
    $tickets = getClientTicket($user, null, null, null, "");
    foreach ($tickets as $ticket)
        if ($ticket->getId() == $idTicket)
            return true;
        
    return false;
}

function isTicketTechnician(User $user, int $idTicket): bool
{
    $tickets = getTechnicianTicket($user, null, null, null, "");
    foreach ($tickets as $ticket)
        if ($ticket->getId() == $idTicket)
            return true;
        
    return false;
}
?>