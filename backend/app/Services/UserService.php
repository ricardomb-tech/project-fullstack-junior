<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Get all users with optional filtering and pagination.
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->getFilteredUsers($filters, $perPage);
    }

    /**
     * Create a new user.
     */
    public function create(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        $user = $this->userRepository->create($data);

        Log::info('User created', ['user_id' => $user->id]);

        return $user;
    }

    /**
     * Update an existing user.
     */
    public function update(int $id, array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user = $this->userRepository->update($id, $data);

        Log::info('User updated', ['user_id' => $id]);

        return $user;
    }

    /**
     * Delete a user.
     */
    public function delete(int $id): bool
    {
        $deleted = $this->userRepository->delete($id);

        if ($deleted) {
            Log::info('User deleted', ['user_id' => $id]);
        }

        return $deleted;
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus(int $id): User
    {
        $user = $this->userRepository->toggleStatus($id);

        Log::info('User status toggled', [
            'user_id' => $id,
            'new_status' => $user->is_active ? 'active' : 'inactive'
        ]);

        return $user;
    }

    /**
     * Get user by ID with invoices.
     */
    public function getWithInvoices(int $id): ?User
    {
        return $this->userRepository->find($id, ['*'], ['invoices']);
    }

    /**
     * Change user password.
     */
    public function changePassword(int $id, string $newPassword): User
    {
        $user = $this->userRepository->updatePassword($id, $newPassword);

        Log::info('User password changed', ['user_id' => $id]);

        return $user;
    }

    /**
     * Get user by ID.
     */
    public function getById(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    /**
     * Get user by email.
     */
    public function getByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    /**
     * Get active users.
     */
    public function getActiveUsers()
    {
        return $this->userRepository->getActiveUsers();
    }

    /**
     * Search users.
     */
    public function search(string $search, int $perPage = 15)
    {
        return $this->userRepository->searchUsers($search, $perPage);
    }

    /**
     * Get users by role.
     */
    public function getByRole(string $role, int $perPage = 15)
    {
        return $this->userRepository->getByRole($role, $perPage);
    }
}
