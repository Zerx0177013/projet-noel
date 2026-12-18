<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;

final class BungalowModel
{
    public function __construct(private PDO $db) {}

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $stmt->execute([$id]);
        $bungalow = $stmt->fetch(PDO::FETCH_ASSOC);

        return $bungalow === false ? null : $bungalow;
    }
}