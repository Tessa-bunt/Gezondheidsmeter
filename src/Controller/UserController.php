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

    public function logout(array $body = [])
    {
        $isJsonRequest = str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');

        if (($_SERVER['REQUEST_METHOD'] ?? 'POST') === 'POST' && !$isJsonRequest) {
            $csrfToken = $body['csrf_token'] ?? '';
            if (
                !is_string($csrfToken)
                || !is_string($_SESSION['csrf_token'] ?? null)
                || !hash_equals($_SESSION['csrf_token'], $csrfToken)
            ) {
                $this->json(['error' => 'Je sessie is verlopen. Probeer opnieuw in te loggen.'], 403);
                exit;
            }
        }

        $sessionId = $_SESSION['session_id'] ?? $body['session_id'] ?? null;
        $accessToken = $_SESSION['access_token'] ?? $body['access_token'] ?? null;

        if (!$accessToken) {
            $authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
            if ($authorization === '' && function_exists('getallheaders')) {
                $headers = getallheaders();
                $authorization = $headers['Authorization'] ?? $headers['authorization'] ?? '';
            }
            if (is_string($authorization) && str_starts_with($authorization, 'Bearer ')) {
                $accessToken = substr($authorization, 7);
            }
        }

        $this->userService->logout(
            is_numeric($sessionId) ? (int) $sessionId : null,
            is_string($accessToken) ? $accessToken : null
        );

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => 'Lax',
                ]
            );
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        if ($isJsonRequest) {
            $this->json(null, 204);
            exit;
        }

        header('Location: Pages/Login.php', true, 303);
        exit;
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
        $isJsonRequest = str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');
        if (!$isJsonRequest) {
            $csrfToken = $body['csrf_token'] ?? '';
            if (
                !is_string($csrfToken)
                || !is_string($_SESSION['csrf_token'] ?? null)
                || !hash_equals($_SESSION['csrf_token'], $csrfToken)
            ) {
                $this->loginFailure('Je sessie is verlopen. Probeer opnieuw in te loggen.', 403, false);
            }
        }

        $username = $body['username'] ?? '';
        $password = $body['password'] ?? '';
        if (!is_string($username) || !is_string($password)) {
            $this->loginFailure('Ongeldige inloggegevens.', 422, $isJsonRequest);
        }

        $username = trim($username);

        $error = $this->validateUserLogin($username, $password);
        if ($error) {
            $this->loginFailure($error, 422, $isJsonRequest);
        }

        try {
            $user = $this->userService->login($username, $password);
        } catch (\Exception $exception) {
            if ($exception->getCode() !== 401) {
                throw $exception;
            }
            $this->loginFailure('Gebruikersnaam of wachtwoord is onjuist.', 401, $isJsonRequest);
        }

        if (!$isJsonRequest) {
            if ($user['role'] === 'app_user') {
                $this->userService->logout($user['session_id'], $user['access_token']);
                unset(
                    $_SESSION['user_id'],
                    $_SESSION['username'],
                    $_SESSION['role'],
                    $_SESSION['session_id'],
                    $_SESSION['access_token']
                );
                $_SESSION['login_error'] = 'Gebruik de Vitaal-app om met een gebruikersaccount in te loggen.';
                header('Location: Pages/Login.php', true, 303);
                exit;
            }

            $destination = $user['role'] === 'super_admin' ? 'Pages/teams.php' : 'Pages/overzicht.php';
            header('Location: ' . $destination, true, 303);
            exit;
        }

        return $this->json($user);
    }

    private function loginFailure(string $message, int $status, bool $isJsonRequest): never
    {
        if ($isJsonRequest) {
            $this->json(['error' => $message], $status);
            exit;
        }

        $_SESSION['login_error'] = $message;
        header('Location: Pages/Login.php', true, 303);
        exit;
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
