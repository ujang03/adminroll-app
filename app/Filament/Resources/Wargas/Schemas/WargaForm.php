<?php

namespace App\Filament\Resources\Wargas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WargaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_rumah'),
                TextInput::make('no_telepon')
                    ->tel(),
                TextInput::make('nik'),
                Select::make('roles')->multiple()->relationship('roles', 'name')->preload()
                    ->default('warga'),
                TextInput::make('nama_lengkap')
                    ->required(),
                TextInput::make('email')
                    ->label('Email Login')
                    ->email()
                    ->required() // BISA DIUBAH: true jika wajib, false jika opsional
                    ->unique(ignoreRecord: true, table: 'wargas') // Unique di tabel wargas
                    ->maxLength(255)
                    ->helperText('Email ini akan digunakan untuk login ke sistem')
                    ->prefixIcon('heroicon-o-envelope')
                    ->suffixIcon('heroicon-m-check-circle')
                    ->validationMessages([
                        'unique' => 'Email ini sudah terdaftar di sistem',
                        'required' => 'Email wajib diisi untuk login',
                    ]),
                TextInput::make('tempat_lahir'),
                DatePicker::make('tanggal_lahir'),
                Select::make('jenis_kelamin')
                    ->options(['L' => 'L', 'P' => 'P'])
                    ->required(),
                Textarea::make('alamat')
                    ->required()
                    ->columnSpanFull(),
                Select::make('agama')
                    ->options([
                        'Islam' => 'Islam',
                        'Kristen' => 'Kristen',
                        'Katolik' => 'Katolik',
                        'Hindu' => 'Hindu',
                        'Buddha' => 'Buddha',
                        'Konghucu' => 'Konghucu',
                    ]),
                TextInput::make('pendidikan'),
                TextInput::make('pekerjaan'),
                Select::make('status_perkawinan')
                    ->options([
                        'Belum Kawin' => 'Belum kawin',
                        'Kawin' => 'Kawin',
                        'Cerai Hidup' => 'Cerai hidup',
                        'Cerai Mati' => 'Cerai mati',
                    ]),
                Select::make('golongan_darah')
                    ->options(['A' => 'A', 'B' => 'B', 'AB' => 'A b', 'O' => 'O']),
                Select::make('status_dalam_keluarga')
                    ->options([
                        'Kepala Keluarga' => 'Kepala keluarga',
                        'Istri' => 'Istri',
                        'Anak' => 'Anak',
                        'Lainnya' => 'Lainnya',
                    ]),
                Select::make('status_tinggal')
                    ->options(['Tetap' => 'Tetap', 'Kontrak' => 'Kontrak', 'Kost' => 'Kost'])
                    ->default('Tetap')
                    ->required(),
                Select::make('kewarganegaraan')
                    ->options(['WNI' => 'W n i', 'WNA' => 'W n a'])
                    ->default('WNI')
                    ->required(),
                TextInput::make('foto'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
