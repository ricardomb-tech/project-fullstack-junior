<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Find user by email.
     */
    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Get active users.
     */
    public function getActiveUsers()
    {
        return $this->model->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Search users by email or name.
     */
    public function searchUsers(string $search, int $perPage = 15)
    {
        return $this->model->where(function ($query) use ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
        })
        ->orderBy('name')
        ->paginate($perPage);
    }

    /**
     * Toggle user status.
     */
    public function toggleStatus(int $id)
    {
        $user = $this->findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
        return $user->fresh();
    }

    /**
     * Update user password.
     */
    public function updatePassword(int $id, string $password)
    {
        $user = $this->findOrFail($id);
        $user->update(['password' => Hash::make($password)]);
        return $user->fresh();
    }

    /**
     * Get users by role.
     */
    public function getByRole(string $role, int $perPage = 15)
    {
        return $this->model->where('role', $role)
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Get users with filters.
     */
    public function getFilteredUsers(array $filters = [], int $perPage = 15)
    {
        $query = $this->model->newQuery();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        return $query->orderBy('name')->paginate($perPage);
    }
}
