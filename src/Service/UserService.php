<?php

namespace App\Service;

use Exception;
use App\Domain\User;
use App\Repository\UserRepository;

class UserService
{
    private $userRepository;
    private $partyRepository;
    private $pdo;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login($username, $password)
    {
        $row = $this->userRepository->findByUsername($username);

        if (!$row || !password_verify($password, $row['password'])) {
            throw new Exception('Gebruikersnaam of wachtwoord is onjuist.', 401);
        }

        $user = $row['username']; // User-object
        $session = $this->userRepository->CreateNewSession((int) $user->id);

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['role'] = $user->role;
        $_SESSION['session_id'] = $session['session_id'];
        $_SESSION['access_token'] = $session['access_token'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return [
            'user_id'       => $user->id,
            'username'      => $user->username,
            'role'          => $user->role,
            'session_id'    => $session['session_id'],
            'access_token'  => $session['access_token'],
            'expires_at'    => $session['expires_at'],
            'refresh_token' => $session['refresh_token'],
        ];
    }

    // superadmin maakt een partij-login (rol 0) + de bijbehorende partij
    public function register($username, $password)
    {
        if ($this->userRepository->findByUsername($username)) {
            throw new Exception('Gebruikersnaam bestaat al.', 409);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $this->pdo->beginTransaction();
        try {
            $user = $this->userRepository->save(new User('0', $username), $passwordHash);
            $this->partyRepository->save((int) $user->id,);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }

        return $user;
    }

    public function logout($sessionId = null, $accessToken = null)
    {
        if (!$sessionId || !$accessToken) {
            return;
        }

        $this->userRepository->deleteSession($sessionId, $accessToken);
    }




    public function requireUser()
    {
        $user = $this->currentUser();
        if (!$user) {
            throw new Exception('Je bent niet ingelogd.', 401);
        }

        return $user;
    }

    public function currentUser()
    {
        $bearerToken = getallheaders()['Authorization'] ?? null;

        if (empty($bearerToken)) {
            return null;
        }
        $accessToken = str_replace('Bearer ', '', $bearerToken);
        $session = $this->userRepository->findSessionByAccessToken($accessToken);
        return $session ? $this->userRepository->findById($session->user_id) : null;
    }

    // partij past zichzelf aan
    public function updateOwnProfile(int $beheerderId, string $name, ?string $abbreviation, ?string $description, ?string $chairman, ?string $logoUrl)
    {
        $this->partyRepository->updateProfile($beheerderId, $name, $abbreviation, $description, $chairman, $logoUrl);
        return $this->partyRepository->findByBeheerderId($beheerderId);
    }
}
