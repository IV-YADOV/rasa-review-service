<?php
namespace App\Repositories;

use App\Database;

final class ReviewRepository
{
    public function __construct(private Database $db) {}

    public function insert(int $clientId, int $rating, ?string $comment, string $ip, ?string $userAgent): void
    {
        $stmt = $this->db->pdo()->prepare('
            INSERT INTO reviews (client_id, rating, comment, ip, user_agent, created_at)
            VALUES (:client_id, :rating, :comment, :ip, :ua, NOW())
        ');
        $stmt->execute([
            ':client_id' => $clientId,
            ':rating' => $rating,
            ':comment' => $comment,
            ':ip' => $ip,
            ':ua' => $userAgent,
        ]);
    }
}
