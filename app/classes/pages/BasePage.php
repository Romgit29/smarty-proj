<?php

namespace Classes\Pages;

use Smarty\Smarty;
use Traits\DatabaseConnectionTrait;

abstract class BasePage extends Smarty
{
    use DatabaseConnectionTrait;
    
    protected ?string $mainQuery;

    public function __construct()
    {
        parent::__construct();
        $this->configLoad('/var/www/html/app/config/app.conf');
    }

    public function setMainQuery(array $params = []): void
    {
    }

    public function setFields(array $params = []): void
    {
    }

    public function checkEntityExists(int $id, string $table): int
    {
        $mysqli = $this->getDbConnection();
        $result = $mysqli->query("SELECT EXISTS (SELECT * FROM articles WHERE id=$id)")->fetch_column();
        $mysqli->close();

        return (int) $result;
    }
}
