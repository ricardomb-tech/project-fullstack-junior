<?php

namespace App\Repositories\Contracts;

interface BaseRepositoryInterface
{
    /**
     * Get all records.
     */
    public function all(array $columns = ['*'], array $relations = []);

    /**
     * Get records with pagination.
     */
    public function paginate(int $perPage = 15, array $columns = ['*'], array $relations = []);

    /**
     * Find a record by ID.
     */
    public function find(int $id, array $columns = ['*'], array $relations = []);

    /**
     * Find a record by ID or throw exception.
     */
    public function findOrFail(int $id, array $columns = ['*'], array $relations = []);

    /**
     * Find records by criteria.
     */
    public function findWhere(array $criteria, array $columns = ['*'], array $relations = []);

    /**
     * Find first record by criteria.
     */
    public function findWhereFirst(array $criteria, array $columns = ['*'], array $relations = []);

    /**
     * Create a new record.
     */
    public function create(array $data);

    /**
     * Update a record.
     */
    public function update(int $id, array $data);

    /**
     * Delete a record.
     */
    public function delete(int $id);

    /**
     * Count records.
     */
    public function count(array $criteria = []);
}
