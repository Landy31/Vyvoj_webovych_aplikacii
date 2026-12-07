<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

/**
 * Database user identity used by Vaííčko authentication.
 * The password hash is never included in JSON output or serialized session identity.
 */
class User extends Model implements IIdentity
{
    protected static ?string $tableName = 'users';

    protected static ?array $fillable = [
        'username',
        'fullName',
        'passwordHash',
        'role',
    ];

    protected ?int $id = null;
    protected ?string $username = null;
    protected ?string $fullName = null;
    protected ?string $passwordHash = null;
    protected ?string $role = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function getPasswordHash(): ?string
    {
        return $this->passwordHash;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    /** Required by Framework\Core\IIdentity. */
    public function getName(): string
    {
        return $this->fullName ?? $this->username ?? 'Používateľ';
    }

    /** Do not expose password hashes if a User instance is ever JSON-encoded. */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'fullName' => $this->fullName,
            'role' => $this->role,
        ];
    }

    /**
     * Keep only the identity data in the session.
     * The ORM result-set cache and password hash are intentionally excluded.
     */
    public function __serialize(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'fullName' => $this->fullName,
            'role' => $this->role,
        ];
    }

    public function __unserialize(array $data): void
    {
        $this->id = isset($data['id']) ? (int)$data['id'] : null;
        $this->username = isset($data['username']) ? (string)$data['username'] : null;
        $this->fullName = isset($data['fullName']) ? (string)$data['fullName'] : null;
        $this->role = isset($data['role']) ? (string)$data['role'] : null;
        $this->passwordHash = null;
    }
}
