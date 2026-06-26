<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function getAll(
        ?string $search,
        ?int $limit,
        bool $execute,
    ) {
        $query = User::where(function ($query) use ($search) {
            // Jika ada parameter pencarian, maka akan melakukan pencarian berdasarkan nama atau email
            if ($search) {
                $query->search($search);
            }
        });

        if ($limit) {
            //take adalah mengambil beberapa data dari query, misal limit 10 maka akan mengambil 10 data
            $query->take($limit);
        }

        if ($execute) {
            return $query->get();
        }

        return $query;
    }
    public function getAllPaginated(?string $search, ?int $rowsPerPage)
    {
        // Mengambil query dari getAll dengan parameter execute false agar tidak langsung dieksekusi
        $query = $this->getAll($search, $rowsPerPage, false);
        return $query->paginate($rowsPerPage);
    }

    public function getById($id)
    {
        //
    }

    public function create(array $data)
    {
        //
    }

    public function update($id, array $data)
    {
        //
    }

    public function delete($id)
    {
        //
    }
}
