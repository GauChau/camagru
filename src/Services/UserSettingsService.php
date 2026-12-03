<?php
declare(strict_types=1);

namespace Camagru\Services;

use Camagru\Repositories\UserRepository;
use PDOException;

final class UserSettingsService
{
    public function __construct(private UserRepository $users)
    {
    }

    /** Un tableau vide indique que les modifications ont été enregistrées. */
    public function update(
        int $userId,
        string $login,
        string $email,
        string $currentPassword,
        string $password,
        string $confirmation,
        bool $commentNotifications = true
    ): array {
        $login = trim($login);
        $email = strtolower(trim($email));
        $errors = [];

        // Mêmes règles qu'à l'inscription.
        if (preg_match('/\A[^\s\p{C}]{3,40}\z/u', $login) !== 1) {
            $errors['login'] = 'Le login doit contenir 3 à 40 caractères, sans espace.';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Renseigne une adresse email valide.';
        }

        $user = $this->users->findById($userId);
        if ($user === null) {
            return ['settings' => 'Ton compte est introuvable. Reconnecte-toi.'];
        }
        if ($currentPassword === '' || !password_verify($currentPassword, $user['password'])) {
            $errors['current_password'] = 'Ton mot de passe actuel est incorrect.';
        }

        if ($password !== '' || $confirmation !== '') {
            if (preg_match('/\A.{10,}\z/us', $password) !== 1 || preg_match('/[0-9]/', $password) !== 1) {
                $errors['password'] = 'Le mot de passe doit contenir au moins 10 caractères et au moins un chiffre.';
            }
            if ($password !== $confirmation) {
                $errors['confirm_password'] = 'Les mots de passe doivent être identiques.';
            }
        }

        if ($errors !== []) {
            return $errors;
        }
        $errors = $this->findConflicts($userId, $login, $email);
        if ($errors !== []) {
            return $errors;
        }

        $passwordHash = $password === '' ? null : password_hash($password, PASSWORD_ARGON2ID);
        try {
            $updated = $this->users->updateSettings($userId, $login, $email, $passwordHash, $user['password'], $commentNotifications);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23505') {
                throw $exception;
            }

            // Les index uniques protègent aussi contre deux modifications simultanées.
            return $this->findConflicts($userId, $login, $email)
                ?: ['settings' => 'Ce login ou cette adresse email est déjà utilisé.'];
        }

        return $updated ? [] : ['settings' => 'Ton compte a été modifié pendant la requête. Réessaie.'];
    }

    private function findConflicts(int $userId, string $login, string $email): array
    {
        $errors = [];
        if ($this->users->isLoginUsedByOther($login, $userId)) {
            $errors['login'] = 'Ce login est déjà utilisé.';
        }
        if ($this->users->isEmailUsedByOther($email, $userId)) {
            $errors['email'] = 'Cette adresse email est déjà utilisée.';
        }

        return $errors;
    }
}
