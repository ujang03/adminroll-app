<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Warga;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\WargaAccountCreated;
use Illuminate\Support\Facades\Log;

class WargaObserver
{
    /**
     * Handle the Warga "created" event.
     */
    public function created(Warga $warga): void
    {

        try {
            //
            // User::create([
            //     'name' => $warga->nama_lengkap,
            //     'email' => $this->generateEmail($warga), // misal: nik@example.com atau nomor_rumah@example.com
            //     'password' => Hash::make('password123'), // password default, bisa diganti nanti
            //     'warga_id' => $warga->id, // relasi ke warga
            //     'role' => 'warga', // role user
            // ]);
            $email = $this->ensureUniqueEmail($warga);
            $password = Str::random(8); // password random

            $user = User::create([
                'name' => $warga->nama_lengkap,
                'email' => $warga->nik . '@system.local',
                'password' => Hash::make($password),
                'warga_id' => $warga->id,
                'role' => 'warga',
            ]);
            session()->flash(
                'success',
                'Warga berhasil dibuat. ' .
                    'Email Login: ' . $user->email . ', ' .
                    'Password: ' . $password
            );
        } catch (\Exception $e) {
            Log::error('Gagal membuat user untuk warga: ' . $e->getMessage(), [
                'warga_id' => $warga->id,
                'nama' => $warga->nama_lengkap,
                'email' => $warga->email ?? 'tidak ada'
            ]);

            session()->flash(
                'error',
                'Warga berhasil dibuat tapi gagal membuat user account. ' .
                    'Error: ' . $e->getMessage()
            );
        }
    }

    private function ensureUniqueEmail(Warga $warga): string
    {
        // PRIORITAS 1: Gunakan email dari form warga
        if (!empty($warga->email)) {
            $email = $warga->email;

            // Cek apakah email sudah ada di tabel users
            if (!User::where('email', $email)->exists()) {
                return $email; // Email tersedia, langsung pakai
            }

            // Jika email sudah ada, generate email alternatif
            // Tapi kasih warning karena user minta pakai email yang didaftarkan
            Log::warning('Email warga sudah digunakan di users table', [
                'email' => $email,
                'warga_id' => $warga->id
            ]);

            // Generate email alternatif dengan tambahan angka
            $baseEmail = $email;
            $counter = 1;

            while (User::where('email', $email)->exists()) {
                $email = pathinfo($baseEmail, PATHINFO_FILENAME) .
                    '_' . $counter . '@' .
                    pathinfo($baseEmail, PATHINFO_EXTENSION);
                $counter++;

                if ($counter > 100) {
                    $email = 'warga_' . uniqid() . '@system.local';
                    break;
                }
            }

            // Flash warning bahwa email berbeda
            session()->flash(
                'warning',
                'Email yang Anda daftarkan sudah digunakan. ' .
                    'Email login diganti menjadi: ' . $email
            );

            return $email;
        }

        // PRIORITAS 2: Jika email tidak diisi, generate dari NIK
        $nikEmail = $warga->nik . '@system.local';

        if (!User::where('email', $nikEmail)->exists()) {
            return $nikEmail;
        }

        // Jika NIK sudah dipakai, generate dengan tambahan
        $counter = 1;
        while (User::where('email', $nikEmail)->exists()) {
            $nikEmail = $warga->nik . '_' . $counter . '@system.local';
            $counter++;

            if ($counter > 100) {
                $nikEmail = 'warga_' . uniqid() . '@system.local';
                break;
            }
        }

        return $nikEmail;
    }

    /**
     * Kirim email credentials ke warga
     */
    private function sendLoginCredentials(User $user, string $password): void
    {
        try {
            // Buat mailables SendLoginCredentials
            Mail::send('emails.login-credentials', [
                'user' => $user,
                'password' => $password
            ], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Akun Login Sistem Warga');
            });
        } catch (\Exception $e) {
            Log::error('Gagal kirim email credentials: ' . $e->getMessage());
        }
    }


    /**
     * Handle the Warga "updated" event.
     */
    public function updated(Warga $warga): void
    {
        if ($warga->isDirty('email')) {
            $user = User::where('warga_id', $warga->id)->first();

            if ($user) {
                $oldEmail = $user->email;
                $newEmail = $warga->email;

                // Cek apakah email baru sudah dipakai user lain
                $emailExists = User::where('email', $newEmail)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if (!$emailExists && !empty($newEmail)) {
                    $user->update(['email' => $newEmail]);

                    Log::info('Email user diupdate', [
                        'warga_id' => $warga->id,
                        'old_email' => $oldEmail,
                        'new_email' => $newEmail
                    ]);
                } elseif ($emailExists) {
                    Log::warning('Gagal update email user - sudah dipakai', [
                        'email' => $newEmail
                    ]);
                }
            }
        }

        //
        if ($warga->isDirty('nama_lengkap')) {
            $user = User::where('warga_id', $warga->id)->first();
            if ($user) {
                $user->update(['name' => $warga->nama_lengkap]);
            }
        }
    }

    /**
     * Handle the Warga "deleted" event.
     */
    public function deleted(Warga $warga): void
    {
        //
        User::where('warga_id', $warga->id)->delete();
    }

    // private function generateEmail($warga)
    // {
    //     // Generate email dari NIK atau nomor rumah
    //     if ($warga->nik) {
    //         return $warga->nik . '@warga.local';
    //     }

    //     // Fallback: pakai kombinasi nomor rumah + random
    //     $base = $warga->nomor_rumah ?? 'warga';
    //     return Str::slug($base) . '_' . $warga->id . '@warga.local';
    // }
    /**
     * Handle the Warga "restored" event.
     */
    public function restored(Warga $warga): void
    {
        //
    }

    /**
     * Handle the Warga "force deleted" event.
     */
    public function forceDeleted(Warga $warga): void
    {
        //
    }
}
