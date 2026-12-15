<?php

namespace App\Domain;

class User
{
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_TEAM_ADMIN = 'team_admin';
    public const ROLE_APP_USER = 'app_user';

    public $id;
    public $username;
    public string $role;

    public function __construct($id, $username, string $role = self::ROLE_APP_USER)
    {
        $this->id = $id;
        $this->username = $username;
        $this->role = $role;
    }

}