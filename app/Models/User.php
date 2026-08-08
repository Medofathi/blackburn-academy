<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table      = 'users';
    protected string $primaryKey = 'id';

    /* ── Finders ────────────────────────────────────────────── */

    public function findByEmail(string $email)
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE email = :email LIMIT 1",
            ['email' => $email]
        )->fetch();
    }

    public function findByUsername(string $username)
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE username = :username LIMIT 1",
            ['username' => $username]
        )->fetch();
    }

    /**
     * Find by email OR username — supports both login styles.
     */
    public function findByEmailOrUsername(string $identifier)
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE email = :identifier
                OR username = :identifier2
             LIMIT 1",
            [
                'identifier'  => $identifier,
                'identifier2' => $identifier,
            ]
        )->fetch();
    }

    public function findActiveByEmail(string $email)
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE email = :email AND status = 'active' LIMIT 1",
            ['email' => $email]
        )->fetch();
    }

    /* ── Mutations ──────────────────────────────────────────── */

    public function createUser(array $data): bool
    {
        $data['password'] = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        return $this->create($data);
    }

    public function verifyEmail(int $id): bool
    {
        return $this->update($id, [
            'email_verified_at' => date('Y-m-d H:i:s'),
            'status'            => 'active',
        ]);
    }

    public function touchLastLogin(int $id): void
    {
        $this->update($id, ['last_login_at' => date('Y-m-d H:i:s')]);
    }

    /* ── Role queries ───────────────────────────────────────── */

    public function students(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE role_id = 3 ORDER BY first_name"
        )->fetchAll();
    }

    public function instructors(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE role_id = 2 ORDER BY first_name"
        )->fetchAll();
    }
 
    public function admins(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE role_id = 1 ORDER BY first_name"
        )->fetchAll();
    }
 
    public function latestByRole(int $roleId, int $limit = 5): array
    {
        $limit = max(1, $limit);

        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE role_id = :role_id
             ORDER BY created_at DESC
             LIMIT {$limit}",
            ['role_id' => $roleId]
        )->fetchAll();
    }
 
    public function countByRole(int $roleId): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE role_id = :role_id",
            ['role_id' => $roleId]
        )->fetchColumn();
    }
 
    /* ── Count helpers ──────────────────────────────────────── */

    public function countStudents(): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE role_id = 3"
        )->fetchColumn();
    }

    public function countInstructors(): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE role_id = 2"
        )->fetchColumn();
    }

    public function recentStudents(int $limit = 5): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE role_id = 3
             ORDER BY created_at DESC
             LIMIT {$limit}"
        )->fetchAll();
    }

    /* ── Remember Me ────────────────────────────────────────── */

    public function updateRememberToken(int $id, string $token): bool
    {
        return $this->update($id, [
            'remember_token' => $token,
        ]);
    }

    public function findByRememberToken(string $token): ?array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE remember_token = :token
             AND deleted_at IS NULL
             LIMIT 1",
            ['token' => $token]
        )->fetch();
    }

    public function clearRememberToken(int $id): bool
    {
        return $this->update($id, ['remember_token' => null]);
    }

    /* ── Failed Login Attempts ──────────────────────────────── */

    public function incrementFailedLogin(int $id): bool
    {
        return $this->query(
            "UPDATE {$this->table}
             SET failed_login_attempts = failed_login_attempts + 1
             WHERE id = :id",
            ['id' => $id]
        )->execute();
    }

    public function resetFailedLogin(int $id): bool
    {
        return $this->update($id, [
            'failed_login_attempts' => 0,
            'last_login_locked_at'  => null,
        ]);
    }

    public function lockAccount(int $id): bool
    {
        return $this->update($id, [
            'last_login_locked_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function isAccountLocked(int $id): bool
    {
        $user = $this->find($id);
        if (!$user) {
            return false;
        }

        if ((int)$user['failed_login_attempts'] < 5) {
            return false;
        }

        if (!$user['last_login_locked_at']) {
            return true;
        }

        $lockedAt = new \DateTime($user['last_login_locked_at']);
        $now = new \DateTime();
        $interval = $now->diff($lockedAt)->i;

        return $interval < 15;
    }

    public function unlockAccount(int $id): bool
    {
        return $this->resetFailedLogin($id);
    }

    /* ── Password Change Tracking ───────────────────────────── */

    public function updateLastPasswordChange(int $id): bool
    {
        return $this->update($id, [
            'last_password_change' => date('Y-m-d H:i:s'),
        ]);
    }

    public function changePassword(int $id, string $password): bool
    {
        return $this->update($id, [
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'last_password_change' => date('Y-m-d H:i:s'),
        ]);
    }

    /* ── Timezone & Language ────────────────────────────────── */

    public function updateTimezone(int $id, string $timezone): bool
    {
        return $this->update($id, ['timezone' => $timezone]);
    }

    public function updatePreferredLanguage(int $id, string $language): bool
    {
        return $this->update($id, ['preferred_language' => $language]);
    }

    public function getTimeZone(int $id): ?string
    {
        $user = $this->find($id);
        return $user['timezone'] ?? 'UTC';
    }

    public function getPreferredLanguage(int $id): ?string
    {
        $user = $this->find($id);
        return $user['preferred_language'] ?? 'en';
    }

    /* ── Two-Factor Authentication ──────────────────────────── */

    public function enableTwoFactor(int $id, string $secret = ''): bool
    {
        return $this->update($id, [
            'two_factor_enabled' => 1,
            'two_factor_secret' => $secret,
        ]);
    }

    public function disableTwoFactor(int $id): bool
    {
        return $this->update($id, [
            'two_factor_enabled' => 0,
            'two_factor_secret' => null,
        ]);
    }

    public function isTwoFactorEnabled(int $id): bool
    {
        $user = $this->find($id);
        return $user && (int)$user['two_factor_enabled'] === 1;
    }

    /* ── Soft Delete ────────────────────────────────────────── */

    public function softDelete(int $id): bool
    {
        return $this->update($id, [
            'deleted_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function restore(int $id): bool
    {
        return $this->update($id, ['deleted_at' => null]);
    }

    public function permanentlyDelete(int $id): bool
    {
        // First, delete all enrollments for this user
        try {
            $this->query(
                "DELETE FROM enrollments WHERE student_id = :id",
                ['id' => $id]
            );
        } catch (\Throwable) {
            // Continue even if no enrollments found
        }

        // Then delete the user
        return $this->delete($id);
    }

    public function onlyTrashed(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE deleted_at IS NOT NULL
             ORDER BY deleted_at DESC"
        )->fetchAll();
    }

    public function withoutTrashed(string $query): string
    {
        return str_replace('FROM ' . $this->table, 'FROM ' . $this->table . ' WHERE deleted_at IS NULL', $query);
    }

    public function allWithoutTrashed(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE deleted_at IS NULL
             ORDER BY created_at DESC"
        )->fetchAll();
    }

    /* ── Count helpers (excluding soft-deleted) ──────────────– */

    public function countActiveUsers(): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE deleted_at IS NULL"
        )->fetchColumn();
    }

    public function countStudentsActive(): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE role_id = 3 AND deleted_at IS NULL"
        )->fetchColumn();
    }

    public function countInstructorsActive(): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE role_id = 2 AND deleted_at IS NULL"
        )->fetchColumn();
    }

    public function countAdminsActive(): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE role_id = 1 AND deleted_at IS NULL"
        )->fetchColumn();
    }

    /* ── Finder methods (excluding soft-deleted) ────────────── */

    public function findActiveById(int $id): ?array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE id = :id AND deleted_at IS NULL
             LIMIT 1",
            ['id' => $id]
        )->fetch();
    }

    public function studentsActive(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE role_id = 3 AND deleted_at IS NULL
             ORDER BY first_name"
        )->fetchAll();
    }

    public function instructorsActive(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE role_id = 2 AND deleted_at IS NULL
             ORDER BY first_name"
        )->fetchAll();
    }

    public function adminsActive(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE role_id = 1 AND deleted_at IS NULL
             ORDER BY first_name"
        )->fetchAll();
    }

    /* ── Filters ────────────────────────────────────────────── */

    public function filterByTimezone(string $timezone): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE timezone = :timezone AND deleted_at IS NULL
             ORDER BY created_at DESC",
            ['timezone' => $timezone]
        )->fetchAll();
    }

    public function filterByLanguage(string $language): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE preferred_language = :language AND deleted_at IS NULL
             ORDER BY created_at DESC",
            ['language' => $language]
        )->fetchAll();
    }

    public function filterByTwoFactorStatus(bool $enabled): array
    {
        $status = $enabled ? 1 : 0;
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE two_factor_enabled = :status AND deleted_at IS NULL
             ORDER BY created_at DESC",
            ['status' => $status]
        )->fetchAll();
    }

    public function filterByFailedLoginAttempts(int $threshold = 5): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE failed_login_attempts >= :threshold AND deleted_at IS NULL
             ORDER BY failed_login_attempts DESC",
            ['threshold' => $threshold]
        )->fetchAll();
    }
}
