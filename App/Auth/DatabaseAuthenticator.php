<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Authenticates users against the users table through the built-in Vaííčko ORM.
 */
class DatabaseAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $users = User::getAll(
            whereClause: '`username` = ?',
            whereParams: [$username],
            limit: 1
        );

        $user = $users[0] ?? null;

        if ($user === null || $user->getPasswordHash() === null) {
            return null;
        }

        if (!password_verify($password, $user->getPasswordHash())) {
            return null;
        }

        return $user;
    }
}
