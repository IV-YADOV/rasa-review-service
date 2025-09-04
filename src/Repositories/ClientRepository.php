<?php
namespace App\Repositories;

use App\Database;
use App\Entities\Client;

final class ClientRepository
{
    public function __construct(private Database $db) {}

    public function findById(int $id): ?Client
    {
        $stmt = $this->db->pdo()->prepare('SELECT id, name FROM clients WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? new Client((int)$row['id'], $row['name']) : null;
    }
}
