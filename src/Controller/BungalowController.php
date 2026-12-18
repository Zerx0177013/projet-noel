<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Model\BungalowModel;
use PDO;

final class BungalowController
{
    private BungalowModel $bungalows;

    public function __construct(private PDO $db)
    {
        $this->bungalows = new BungalowModel($db);
    }

}