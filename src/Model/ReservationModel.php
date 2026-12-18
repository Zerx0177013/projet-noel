<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;

final class ReservationModel
{
    public function __construct(private PDO $db) {}

}
