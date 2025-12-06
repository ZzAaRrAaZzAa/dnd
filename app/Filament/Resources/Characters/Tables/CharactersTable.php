<?php

namespace App\Filament\Resources\Characters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CharactersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('')
                    ->circular()
                    ->size(40),
                
                TextColumn::make('name')
                    ->label('Имя')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('class')
                    ->label('Класс')
                    ->badge()
                    ->sortable(),
                
                TextColumn::make('level')
                    ->label('Уровень')
                    ->numeric()
                    ->sortable(),
                
                TextColumn::make('gamer.name')
                    ->label('Игрок')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('current_hp')
                    ->label('HP')
                    ->numeric()
                    ->sortable()
                    ->formatStateUsing(fn ($state, $record) => $state . '/' . $record->max_hp),
                
                TextColumn::make('armor_class')
                    ->label('КБ')
                    ->numeric()
                    ->sortable(),
                
                IconColumn::make('inspiration')
                    ->label('Вдохновение')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
