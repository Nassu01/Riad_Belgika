<?php

namespace App\Filament\Resources\Settings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('site_name')
                    ->label('Site name')
                    ->searchable()
                    ->sortable(),

                ImageColumn::make('logo')
                    ->label('Navbar logo')
                    ->disk('public'),

                ImageColumn::make('footer_logo')
                    ->label('Footer logo')
                    ->disk('public'),

                TextColumn::make('contact_email')
                    ->label('Contact email')
                    ->searchable(),

                TextColumn::make('contact_phone')
                    ->label('Contact phone'),

                TextColumn::make('navbar_links')
                    ->label('Navbar links')
                    ->formatStateUsing(fn ($state) => is_array($state) ? count($state) . ' items' : '0 items'),

                TextColumn::make('footer_links')
                    ->label('Footer links')
                    ->formatStateUsing(fn ($state) => is_array($state) ? count($state) . ' items' : '0 items'),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
