<?php

namespace App\Filament\Resources\Characters\Schemas;

use App\Models\Skill;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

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
                                
                                Select::make('class_id')
                                    ->label('Класс')
                                    ->relationship('dndClass', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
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
                                TextInput::make('param.strength')
                                    ->label('Сила (STR)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('param.dexterity')
                                    ->label('Ловкость (DEX)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('param.constitution')
                                    ->label('Телосложение (CON)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('param.intelligence')
                                    ->label('Интеллект (INT)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('param.wisdom')
                                    ->label('Мудрость (WIS)')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20)
                                    ->default(10),
                                
                                TextInput::make('param.charisma')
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
                                Toggle::make('param.inspiration')
                                    ->label('Вдохновение'),
                                
                                TextInput::make('param.proficiency_bonus')
                                    ->label('Бонус мастерства')
                                    ->required()
                                    ->numeric()
                                    ->minValue(2)
                                    ->maxValue(6)
                                    ->default(2),
                                
                                TextInput::make('param.passive_wisdom')
                                    ->label('Пассивная мудрость')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(20),
                                
                                TextInput::make('param.armor_class')
                                    ->label('Класс брони')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(30)
                                    ->default(10),
                                
                                TextInput::make('param.initiative')
                                    ->label('Инициатива')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                                
                                TextInput::make('param.speed')
                                    ->label('Скорость')
                                    ->required()
                                    ->numeric()
                                    ->suffix('фт')
                                    ->default(30),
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
                        
                        Tab::make('Навычки')
                            ->schema([
                                Select::make('skills')
                                    ->label('Навычки')
                                    ->relationship('skills', 'name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->rules([
                                        function () {
                                            return function (string $attribute, $value, \Closure $fail) {
                                                if (!is_array($value) || count($value) <= 1) {
                                                    return;
                                                }
                                                
                                                $skills = Skill::whereIn('id', $value)->get(['id', 'name', 'param']);
                                                $params = [];
                                                $duplicateSkills = [];
                                                
                                                foreach ($skills as $skill) {
                                                    if (isset($params[$skill->param])) {
                                                        $duplicateSkills[] = $skill->name;
                                                        $duplicateSkills[] = $params[$skill->param];
                                                    } else {
                                                        $params[$skill->param] = $skill->name;
                                                    }
                                                }
                                                
                                                if (!empty($duplicateSkills)) {
                                                    $fail('Не можна вибрати дві навички з однаковим параметром. Конфліктуючі навички: ' . implode(', ', array_unique($duplicateSkills)));
                                                }
                                            };
                                        },
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
