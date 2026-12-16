<?php

namespace App\Repository;

use App\Domain\User;
use App\Domain\Session;
use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function CreateNewSession($userId)
    {
        $accessToken = bin2hex(random_bytes(32));
        $refreshToken = bin2hex(random_bytes(32));
        $expiresAt = (new \DateTime())->modify('+1 hour');

        $stmt = $this->pdo->prepare('INSERT INTO sessions (user_id, access_token, expires_at, refresh_token) VALUES (?, ?, ?, ?)');
        $stmt->execute([$userId, $accessToken, $expiresAt->format('Y-m-d H:i:s'), $refreshToken]);

        return [
            'session_id' => (int) $this->pdo->lastInsertId(),
            'access_token' => $accessToken,
            'expires_at' => $expiresAt,
            'refresh_token' => $refreshToken,
        ];
    }

    public function findSessionByAccessToken($accessToken)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM sessions WHERE access_token = ?');
        $stmt->execute([$accessToken]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Session(
            (int) $row['user_id'],
            (int) $row['id'],
            $row['access_token'],
            new \DateTime($row['expires_at']),
            $row['refresh_token']
        );
    }

    public function findSessionByRefreshToken($refreshToken)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM sessions WHERE refresh_token = ?');
        $stmt->execute([$refreshToken]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Session(
            (int) $row['user_id'],
            (int) $row['id'],
            $row['access_token'],
            new \DateTime($row['expires_at']),
            $row['refresh_token']
        );
    }

    public function findSessionById($sessionId)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM sessions WHERE id = ?');
        $stmt->execute([$sessionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Session(
            (int) $row['user_id'],
            (int) $row['id'],
            $row['access_token'],
            new \DateTime($row['expires_at']),
            $row['refresh_token']
        );
    }


    public function UpdateSession($sessionId, $accessToken, $refreshToken)
    {

        $expiresAt = (new \DateTime())->modify('+1 hour');
        //update accestoken
        $accessToken = bin2hex(random_bytes(32));

        $stmt = $this->pdo->prepare('UPDATE sessions SET access_token = ?, expires_at = ?, refresh_token = ? WHERE id = ?');
        $stmt->execute([$accessToken, $expiresAt->format('Y-m-d H:i:s'), $refreshToken, $sessionId]);

        return [
            'session_id' => $sessionId,
            'access_token' => $accessToken,
            'expires_at' => $expiresAt,
            'refresh_token' => $refreshToken,
        ];
    }

    public function deleteSession($sessionId, $accessToken)
    {
        $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE id = ? AND access_token = ?');
        $stmt->execute([$sessionId, $accessToken]);
    }


    public function findByUsername($username)
    {
        $query = 'SELECT * FROM gm_users WHERE username = ?';
        $statement = $this->pdo->prepare($query);
        $statement->execute([$username]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return [
            'username'     => $this->makeUser($row),
            'password' => $row['password'],
        ];
    }

    public function save(User $user, $passwordHash)
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO gm_users (username, password, role) VALUES (?, ?, ?)'
        );
        $statement->execute([
            $user->username,
            $passwordHash,
            $user->role,
        ]);

        return new User(
            (string) $this->pdo->lastInsertId(),
            $user->username,
            $user->role,
        );
    }

    private function makeUser(array $row)
    {
        return new User(
            (string) $row['user_id'],
            (string) $row['username'],
            (string) $row['role'],
        );
    }

    public function findById($userId)
    {
        $query = 'SELECT * FROM gm_users WHERE user_id = ?';
        $statement = $this->pdo->prepare($query);
        $statement->execute([$userId]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->makeUser($row);
    }

    public function update(User $user): ?User
    {
        $stmt = $this->pdo->prepare('UPDATE gm_users SET username = ? WHERE user_id = ?');
        $stmt->execute([$user->username, $user->id]);
        return $this->findById($user->id);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM gm_users WHERE user_id = ?');
        $stmt->execute([$id]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $stmt = $this->pdo->prepare('UPDATE gm_users SET password = ? WHERE user_id = ?');
        $stmt->execute([$passwordHash, $id]);
    }

    public function updateUsername(int $id, string $username): void
    {
        $stmt = $this->pdo->prepare('UPDATE gm_users SET username = ? WHERE user_id = ?');
        $stmt->execute([$username, $id]);
    }
}
