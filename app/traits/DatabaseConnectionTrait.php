<?php

namespace Traits;

trait DatabaseConnectionTrait
{
    public function getDbConnection(): \mysqli
    {
        return new \mysqli(
            $this->getConfigVars('dbHost'), 
            $this->getConfigVars('dbUser'),
            $this->getConfigVars('dbPassword'),
            $this->getConfigVars('dbName')
        );
    }
}
