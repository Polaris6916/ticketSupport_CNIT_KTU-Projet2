<?php
require_once __DIR__ . '/../connexion.php';

class Attachment
{
    private int $id;

    public function __construct(
        private string $orinalName,
        private string $storedPath,
        private int $sizeBytes,
        private DateTime $createdAt
    )
    {}

    public function getId(): int
    {
        return $this->id;
    }
    
    public function getOriginalName(): string
    {
        return $this->orinalName;
    }

    public function getStoredPath(): string
    {
        return $this->storedPath;
    }

    public function getSizeBytes(): int
    {
        return $this->sizeBytes;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function addToComment(int $commentId): void
    {
        global $conn;

        $originalName = $this->getOriginalName();
        $storedPath = $this->getStoredPath();
        $sizeBytes = $this->getSizeBytes();
        $createdAt = $this->getCreatedAt()->format('Y-m-d H:i:s');

        $stmt = $conn->prepare("
            INSERT INTO attachment (id, comment_id, original_name, stored_path, size_bytes, created_at)
            VALUES (NULL, ?, ?, ?, ?, ?);
        ");
        $stmt->bind_param("issis", $commentId, $originalName, $storedPath, $sizeBytes, $createdAt);
        $stmt->execute();
        $this->setId($conn->insert_id);
        $stmt->close();
    }
}

function getAttachmentsByCommentId(int $commentId): array
{
    global $conn;

    $stmt = $conn->prepare("
        SELECT id, original_name, stored_path, size_bytes, created_at
        FROM attachment 
        WHERE comment_id = ?");
    $stmt->bind_param('i', $commentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    $attachments = [];
    while ($row = $result->fetch_assoc()) {
        $newAttachment = new Attachment(
            $row['original_name'],
            $row['stored_path'],
            (float)$row['size_bytes'],
            new DateTime($row['created_at'])
        );

        $newAttachment->setId($row['id']);
        $attachments[] = $newAttachment;
    }

    return $attachments;
}

?>