<?php

function requirePageRole(string $requiredRole): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $pagesDirectory = dirname($scriptName);
    if (strtolower(basename($pagesDirectory)) === 'components') {
        $pagesDirectory = dirname($pagesDirectory);
    }
    $pagesDirectory = rtrim($pagesDirectory, '/');
    $loginPath = $pagesDirectory . '/Login.php';

    if (empty($_SESSION['user_id']) || !is_string($_SESSION['role'] ?? null)) {
        header('Location: ' . $loginPath, true, 303);
        exit;
    }

    if ($_SESSION['role'] !== $requiredRole) {
        http_response_code(403);

        $roleLabels = [
            'super_admin' => 'super admin',
            'team_admin' => 'team admin',
            'app_user' => 'app-gebruiker',
        ];
        $roleLabel = $roleLabels[$_SESSION['role']] ?? 'onbekende rol';
        $username = htmlspecialchars((string) ($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8');
        $dashboardPaths = [
            'super_admin' => 'teams.php',
            'team_admin' => 'overzicht.php',
        ];
        $dashboardLink = '';

        if (isset($dashboardPaths[$_SESSION['role']])) {
            $dashboardLink = '<p><a href="' . $pagesDirectory . '/' . $dashboardPaths[$_SESSION['role']] . '">Naar je eigen overzicht</a></p>';
        }

        echo '<!DOCTYPE html><html lang="nl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Geen toegang</title></head><body><main><h1>Je hoort hier niet te zijn.</h1><p>' . $username . ', je bent ingelogd als ' . $roleLabel . ' en hebt geen toegang tot deze pagina.</p>' . $dashboardLink . '</main></body></html>';
        exit;
    }
}
