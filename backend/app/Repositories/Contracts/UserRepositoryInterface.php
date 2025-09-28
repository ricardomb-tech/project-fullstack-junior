<?php

namespace App\Repositories\Contracts;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Find user by email.
     */
    public function findByEmail(string $email);

    /**
     * Get active users.
     */
    public function getActiveUsers();

    /**
     * Search users by email or name.
     */
    public function searchUsers(string $search, int $perPage = 15);

    /**
     * Toggle user status.
     */
    public function toggleStatus(int $id);

    /**
     * Update user password.
     */
    public function updatePassword(int $id, string $password);

    /**
     * Get users by role.
     */
    public function getByRole(string $role, int $perPage = 15);
}
