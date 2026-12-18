<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Model\FermetureModel;
use PDO;

final class FermetureController
{
    private FermetureModel $fermetures;

    public function __construct(private PDO $db)
    {
        $this->fermetures = new FermetureModel($db);
    }

}
