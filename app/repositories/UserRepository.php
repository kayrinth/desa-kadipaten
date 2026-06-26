<?php

namespace App\Repositories;

use App\Helpers\ResponseHelper;
use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;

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

    public function getById(string $id)
    {
        $query = User::where('id', $id);
        return $query->first();
    }

    public function create(array $data)
    {
        DB::beginTransaction();

        try {
            $user = new User;
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = bcrypt($data['password']);
            $user->save();
            DB::commit();
            return $user;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    public function update($id, array $data)
    {
        DB::beginTransaction();
        try {
            $user = User::find($id);
            $user->name = $data['name'];

            if (isset($data['password'])) {
                $user->password = bcrypt($data['password']);
            }

            $user->save();
            DB::commit();
            return $user;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    public function delete(string $id)
    {
        try {
            $user = User::find($id);
            $user->delete();
            DB::commit();
            return $user;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
