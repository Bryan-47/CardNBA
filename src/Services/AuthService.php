<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use InvalidArgumentException;

final class AuthService
{
    public function register(string $username, string $email, string $password): ?User
    {
        if ($username === '' || mb_strlen($username) > 50
            || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150
            || strlen($password) < 8) {
            throw new InvalidArgumentException(
                'Pseudo (50 caractères max), email valide et mot de passe (8 caractères min) obligatoires.'
            );
        }

        return User::create($username, $email, password_hash($password, PASSWORD_DEFAULT));
    }

    public function attempt(string $email, string $password): ?User
    {
        $user = User::findByEmail($email);

        return ($user !== null && $user->verifyPassword($password)) ? $user : null;
    }

    public function login(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user->getId();
        $_SESSION['username'] = $user->getUsername();
        $_SESSION['role']     = $user->getRole();
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function currentUsername(): ?string
    {
        return $_SESSION['username'] ?? null;
    }

    public function currentRole(): ?string
    {
        return $_SESSION['role'] ?? null;
    }

    public function currentUser(): ?User
    {
        return $this->isLoggedIn() ? User::findById((int) $_SESSION['user_id']) : null;
    }
}
