<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Reader;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class UsersImport implements ToModel, WithStartRow
{
    protected static $passwordHashCache = [];

    public function startRow(): int
    {
        return 2;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $name = trim((string)($row[0] ?? ''));
        $email = trim((string)($row[1] ?? ''));
        
        if (empty($name) || empty($email)) {
            return null;
        }

        // Buscar duplicados para evitar fallos de clave única
        if (User::where('email', $email)->exists()) {
            return null;
        }

        $passwordRaw = trim((string)($row[2] ?? ''));
        if (empty($passwordRaw)) {
            $passwordRaw = '12345678';
        }

        // Optimización Crítica: Caché de Hashing Bcrypt para evitar timeout de 60s
        if (!isset(self::$passwordHashCache[$passwordRaw])) {
            self::$passwordHashCache[$passwordRaw] = Hash::make($passwordRaw);
        }
        $passwordHash = self::$passwordHashCache[$passwordRaw];

        $role = strtolower(trim((string)($row[3] ?? 'user')));
        if (!in_array($role, ['superadmin', 'librarian', 'admin', 'user'])) {
            $role = 'user';
        }
        if ($role === 'admin') {
            $role = 'librarian';
        }

        $position = trim((string)($row[4] ?? ''));

        $user = User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => $passwordHash,
            'role'     => $role,
            'position' => $position ?: null,
        ]);

        // Sincronizar lector
        Reader::updateOrCreate(
            ['email' => $user->email],
            ['name' => $user->name]
        );

        return $user;
    }
}
