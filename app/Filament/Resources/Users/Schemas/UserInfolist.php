<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Dom\Text;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('roles')
                    ->label('Roles')
                    ->badge()
                    ->getStateUsing(function ($record) {
                        return $record->roles->pluck('name')->toArray();
                    }),
                TextEntry::make('email_verified_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn(User $record): bool => $record->trashed()),
            ]);
    }
}
