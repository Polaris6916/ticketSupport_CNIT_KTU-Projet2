<?php
require_once __DIR__ . '/../connexion.php';
require_once __DIR__ . '/user.php';
require_once __DIR__ . '/ticket.php';
require_once __DIR__ . '/attachments.php';

class Comment
{
    public function __construct(
        private int $id,
        private Ticket $ticket,
        private User $author,
        private string $content,
        private DateTime $created_at,
        private array $attachments)
    {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getTicket(): Ticket
    {
        return $this->ticket;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getCreated_At(): DateTime
    {
        return $this->created_at;
    }

    public function getAttachments()
    {
        return $this->attachments;
    }
}

class Conversation
{
    private Ticket $ticket;
    private array $comments = [];
    private int $lenght = 0;

    private int $lenghtClient = 0;
    private int $lenghtTechninician = 0;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function getTicket()
    {
        return $this->ticket;
    }

    public function getLenght()
    {
        return $this->lenght;
    }

    public function getLenghtClient()
    {
        return $this->lenghtClient;
    }

    public function getLenghtTechnician()
    {
        return $this->lenghtTechninician;
    }

    public function addComment(string $message, User $user, array $attachments)
    {
        global $conn;

        $ticketId = $this->ticket->getId();
        $userId = $user->getId();

        $createdAt = date('Y-m-d H:i:s');
        $created = new DateTime($createdAt);
        $stmt = $conn->prepare(
            'INSERT INTO comment (ticket_id, author_id, content, created_at)
            VALUES (?, ?, ?, ?);');
        $stmt->bind_param("iiss", $ticketId, $userId, $message, $createdAt);
        $stmt->execute();
        $newId = $conn->insert_id;
        $stmt->close();
        
        foreach ($attachments as $attachment)
            $attachment->addToComment($newId);

        $comment = new Comment(
            $newId,
            $this->ticket,
            $user,
            $message,
            $created,
            $attachments
        );
        $this->comments[] = $comment;

        $this->lenght++;
        if ($user->isClient())
            $this->lenghtClient++;
        elseif ($user->isTechnician())
            $this->lenghtTechninician++;
    }

    public function getAllMessage()
    {
        $comments = [];
        global $conn;
        $ticketId = $this->ticket->getId();

        $stmt = $conn->prepare(
            'SELECT id, author_id, content, created_at
            FROM comment
            WHERE ticket_id = ?
            ORDER BY created_at');
        $stmt->bind_param("i", $ticketId);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        while ($ligne = $result->fetch_assoc())
        {   
            $date = new DateTime($ligne['created_at']);
            $comment = new Comment(
                $ligne['id'],
                $this->ticket,
                getUserByID($ligne['author_id']),
                $ligne['content'],
                $date,
                getAttachmentsByCommentId($ligne['id'])
            );
            $comments[] = $comment;
            $this->lenght++;
        }
        $this->comments = $comments;
    }

    public function getCommentId(int $id)
    {
        return $this->comments[$id];
    }
}
?>