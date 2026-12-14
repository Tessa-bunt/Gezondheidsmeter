<?php

namespace App\Controller;

use App\Service\UserService;

class UserController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function logout()
    {
        $body = json_decode(file_get_contents('php://input'), true);

        $this->userService->logout($body['session_id'] ?? null);
        $this->json(null, 204);
    }

    // superadmin maakt een partij aan
    public function register(array $body)
    {

        $username = trim($body['username'] ?? '');
        $password = (string) ($body['password'] ?? '');

        $error = $this->validateUserLogin($username, $password);
        if ($error) {
            $this->json(['error' => $error], 422);
            exit;
        }

        if (strlen($password) < 8) {
            $this->json(['error' => 'Wachtwoord moet minstens 8 tekens bevatten.'], 422);
            exit;
        }

        $user = $this->userService->register(
            $username,
            $password,

        );
        return $this->json($user, 201);
    }

    public function login(array $body)
    {
        $username = $body['username'] ?? '';
        $password = $body['password'] ?? '';

        $error = $this->validateUserLogin($username, $password);
        if ($error) {
            $this->json(['error' => $error], 422);
            exit;
        }

        $user = $this->userService->login($username, $password);
        return $this->json($user);
    }

    // partij past zichzelf aan
    public function update(array $body)
    {

        $name = trim($body['naam'] ?? '');
        if ($name === '') {
            $this->json(['error' => 'Naam is verplicht.'], 422);
            exit;
        }


        $updated = $this->userService->updateOwnProfile(
            (int) $body['beheerder_id'],
            $name,
            $body['afkorting'] ?? null,
            $body['beschrijving'] ?? null,
            $body['voorzitter'] ?? null,
            $body['logo_url'] ?? null
        );
        return $this->json($updated);
    }



    private function json(mixed $body, int $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($body);
    }

    private function validateUserLogin($username, $password): string
    {
        if ($username === "" || $password === "") {
            return "Username and password are required.";
        }

        if (mb_strlen($username) < 3 || mb_strlen($username) > 100) {
            return "Username must be between 3 and 100 characters.";
        }
        return '';
    }

    public function me()
    {
        $user = $this->userService->currentUser();
        if (!$user) {
            $this->json(['error' => 'Not authorized'], 403);
            exit;
        }
        return $this->json($user);
    }
}
