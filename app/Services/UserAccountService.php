<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserAccountService
{
    /**
     * Membuat akun customer baru dengan username unik & password acak.
     *
     * @return array{0: User, 1: string} [$user, $plainPassword]
     */
    public function createCustomerAccount(string $name, string $phone, ?string $email = null): array
    {
        $username = $this->generateUniqueUsername($name);
        $plainPassword = $this->generateCustomerPassword();

        $user = User::create([
            'name' => $name,
            'username' => $username,
            'phone' => $phone,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'role' => User::ROLE_CUSTOMER,
        ]);

        return [$user, $plainPassword];
    }

    /**
     * Cari akun customer berdasarkan nomor telepon.
     * Dipakai saat admin membuat proyek baru untuk cek apakah customer sudah ada.
     */
    public function findByPhone(string $phone): ?User
    {
        return User::query()
            ->where('phone', $phone)
            ->where('role', User::ROLE_CUSTOMER)
            ->first();
    }

    /**
     * Cari akun customer berdasarkan nomor telepon, atau buat baru jika belum ada.
     *
     * @return array{0: User, 1: string|null} [$user, $plainPassword] — $plainPassword null jika user sudah ada sebelumnya.
     */
    public function findOrCreateByPhone(string $name, string $phone, ?string $email = null): array
    {
        $existing = $this->findByPhone($phone);

        if ($existing) {
            return [$existing, null];
        }

        return $this->createCustomerAccount($name, $phone, $email);
    }

    public function generateUniqueUsername(string $name): string
    {
        $base = Str::slug($name, '');
        $base = $base === '' ? 'customer' : strtolower($base);

        $username = $base;
        $suffix = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . $suffix;
            $suffix++;
        }

        return $username;
    }

    public function resetPassword(User $user): string
    {
        $plainPassword = $this->generateCustomerPassword();

        $user->forceFill([
            'password' => Hash::make($plainPassword),
            // Invalidate sesi "remember me" yang aktif di device lain.
            'remember_token' => Str::random(60),
        ])->save();

        return $plainPassword;
    }

    /**
     * Generate password acak dengan format nakaXXXXX (5 digit angka acak).
     */
    private function generateCustomerPassword(): string
    {
        return 'naka' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
    }
}
