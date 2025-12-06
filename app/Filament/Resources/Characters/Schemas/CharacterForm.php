<?php

namespace App\Filament\Resources\Characters\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class CharacterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()
                    ->tabs([
                        Tab::make('Основная информация')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Имя')
                                    ->required()
                                    ->maxLength(255),
                                
                                Select::make('class')
                                    ->label('Класс')
                                    ->options([
                                        'Barbarian' => 'Варвар',
                                        'Bard' => 'Бард',
                                        'Cleric' => 'Жрец',
                                        'Druid' => 'Друид',
                                        'Fighter' => 'Воин',
                                        'Monk' => 'Монах',
                                        'Paladin' => 'Паладин',
                                        'Ranger' => 'Следопыт',
                                        'Rogue' => 'Плут',
                                        'Sorcerer' => 'Чародей',
                                        'Warlock' => 'Колдун',
                                        'Wizard' => 'Волшебник',
                                    ])
                                    ->required()
                                    ->native(false),
                                
                                TextInput::make('level')
                                    ->label('Уровень')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(1),
                                
                                Select::make('gamer_id')
                                    ->label('Игрок')
                                    ->relationship('gamer', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                
                                FileUpload::make('image')
                                    ->label('Изображение')
                                    ->image()
                                    ->directory('characters')
                                    ->visibility('public'),
                            ])
                            ->columns(2),
                        
                        Tab::make('Характеристики')
                            ->schema([
                                TextInput::make('strength')
                                    ->label('Сила (STR)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('dexterity')
                                    ->label('Ловкость (DEX)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('constitution')
                                    ->label('Телосложение (CON)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('intelligence')
                                    ->label('Интеллект (INT)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('wisdom')
                                    ->label('Мудрость (WIS)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('charisma')
                                    ->label('Харизма (CHA)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                            ])
                            ->columns(3),
                        
                        Tab::make('Игровые параметры')
                            ->schema([
                                Toggle::make('inspiration')
                                    ->label('Вдохновение'),
                                
                                TextInput::make('proficiency_bonus')
                                    ->label('Бонус мастерства')
                                    ->required()
                                    ->numeric()
                                    ->minValue(2)
                                    ->maxValue(6)
                                    ->default(2),
                                
                                TextInput::make('passive_wisdom')
                                    ->label('Пассивная мудрость')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20),
                                
                                TextInput::make('armor_class')
                                    ->label('Класс брони')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(30)
                                    ->default(10),
                                
                                TextInput::make('initiative')
                                    ->label('Инициатива')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                                
                                TextInput::make('speed')
                                    ->label('Скорость')
                                    ->required()
                                    ->numeric()
                                    ->suffix('фт')
                                    ->default(30),
                                
                                Select::make('hit_dice')
                                    ->label('Кости здоровья')
                                    ->options([
                                        'd12' => 'D12',
                                        'd10' => 'D10',
                                        'd8' => 'D8',
                                        'd6' => 'D6',
                                    ])
                                    ->required()
                                    ->default('d8')
                                    ->native(false),
                            ])
                            ->columns(3),
                        
                        Tab::make('Здоровье')
                            ->schema([
                                TextInput::make('max_hp')
                                    ->label('Максимум HP')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1),
                                
                                TextInput::make('current_hp')
                                    ->label('Текущее HP')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(1),
                                
                                TextInput::make('temp_hp')
                                    ->label('Временное HP')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0),
                            ])
                            ->columns(3),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
