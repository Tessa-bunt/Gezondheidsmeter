<?php

namespace App\Domain;

class Session
{
    public int $user_id;
    public int $session_id;
    public string $access_token;
    public \DateTime $expires_at;
    public string $refresh_token;

    public function __construct(int $user_id, int $session_id, string $access_token, \DateTime $expires_at, string $refresh_token)
    {
        $this->user_id = $user_id;
        $this->session_id = $session_id;
        $this->access_token = $access_token;
        $this->expires_at = $expires_at;
        $this->refresh_token = $refresh_token;
    }
}