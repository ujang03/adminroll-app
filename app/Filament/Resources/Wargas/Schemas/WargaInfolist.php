<?php

namespace App\Filament\Resources\Wargas\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class WargaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nomor_rumah')
                    ->placeholder('-'),
                TextEntry::make('no_telepon')
                    ->placeholder('-'),
                TextEntry::make('nik')
                    ->placeholder('-'),
                TextEntry::make('role'),
                TextEntry::make('nama_lengkap'),
                TextEntry::make('tempat_lahir')
                    ->placeholder('-'),
                TextEntry::make('tanggal_lahir')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('jenis_kelamin')
                    ->badge(),
                TextEntry::make('alamat')
                    ->columnSpanFull(),
                TextEntry::make('agama')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('pendidikan')
                    ->placeholder('-'),
                TextEntry::make('pekerjaan')
                    ->placeholder('-'),
                TextEntry::make('status_perkawinan')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('golongan_darah')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('status_dalam_keluarga')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('status_tinggal')
                    ->badge(),
                TextEntry::make('kewarganegaraan')
                    ->badge(),
                TextEntry::make('foto')
                    ->placeholder('-'),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
