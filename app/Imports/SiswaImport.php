<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class SiswaImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsOnError,
    SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    private $imported = 0;
    private $skipped = 0;

    public function model(array $row)
    {
        $email = $row['email'] ?? null;
        $nis = $row['nis'] ?? null;
        $nama = $row['nama'] ?? null;
        $kelas = $row['kelas'] ?? null;
        $password = $row['password'] ?? 'siswa123';

        if (!$email || !$nis || !$nama || !$kelas) {
            $this->skipped++;
            return null;
        }

        if (User::where('email', $email)->exists()) {
            $this->skipped++;
            return null;
        }

        $this->imported++;

        return new User([
            'nis'        => $nis,
            'name'       => $nama,
            'class'      => $kelas,
            'email'      => $email,
            'password'   => Hash::make($password),
            'role'       => 'siswa',
            'has_voted'  => false,
        ]);
    }

    public function rules(): array
    {
        return [
            'nis' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
            'email' => 'required|email',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nis.required' => 'NIS wajib diisi',
            'nama.required' => 'Nama wajib diisi',
            'kelas.required' => 'Kelas wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email tidak valid',
        ];
    }

    public function getImported(): int
    {
        return $this->imported;
    }

    public function getSkipped(): int
    {
        return $this->skipped;
    }
}
