<?php

namespace App\Filament\Resources\Wargas\Pages;

use App\Filament\Resources\Wargas\WargaResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateWarga extends CreateRecord
{
    protected static string $resource = WargaResource::class;


    protected function afterCreate(): void
    {
        $warga = $this->record;

        // Buat user untuk warga ini
        $user = User::create([
            'name' => $warga->nama_lengkap,
            'email' => $warga->email,
            'password' => Hash::make('warga123'),
            'warga_id' => $warga->id,
            'role' => 'warga',
        ]);

        Notification::make()
            ->title('User account created')
            ->body("Email: {$user->email}, Password: warga123")
            ->success()
            ->send();
    }
}
