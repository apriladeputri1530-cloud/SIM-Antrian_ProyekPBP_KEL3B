<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Session\Handlers\FileHandler;

class Session extends BaseConfig
{
    /**
     * Session Driver
     */
    public string $driver = FileHandler::class;

    /**
     * Session Cookie Name
     */
    public string $cookieName = 'ci_session';

    /**
     * Session Expiration
     */
    public int $expiration = 7200;

    /**
     * Save Path
     */
    public string $savePath = WRITEPATH . 'session';

    /**
     * Match IP
     */
    public bool $matchIP = false;

    /**
     * Time to Update
     */
    public int $timeToUpdate = 300;

    /**
     * Regenerate Destroy
     */
    public bool $regenerateDestroy = false;

    /**
     * Database Connection
     */
    public ?string $DBGroup = null;
}