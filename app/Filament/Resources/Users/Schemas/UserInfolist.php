<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // =========================
                // Profile Section
                // =========================
                Section::make('Profile')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                // Avatar
                                ImageEntry::make('avatar')
                                    ->disk('public')
                                    ->circular()
                                    ->size(120)
                                    ->defaultImageUrl(
                                        asset('images/user-placeholder.svg')
                                    ),

                                // User Info
                                Grid::make(1)
                                    ->schema([

                                        TextEntry::make('name')
                                            ->weight('bold')
                                            ->size('lg'),

                                        TextEntry::make('email')
                                            ->label('Email')
                                            ->copyable(),

                                        TextEntry::make('email_verified_at')
                                            ->badge()
                                            ->color(fn ($state) =>
                                            $state ? 'success' : 'gray'
                                            )
                                            ->formatStateUsing(fn ($state) =>
                                            $state ? 'Verified' : 'Not Verified'
                                            ),

                                    ]),

                            ]),

                    ]),

                // =========================
                // Meta Section
                // =========================
                Section::make('Meta Information')
                    ->schema([

                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime()
                            ->placeholder('-'),

                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->since()
                            ->placeholder('-'),

                    ])
                    ->columns(2),

            ]);
    }
}
