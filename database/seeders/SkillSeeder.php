<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
    use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'Акробатика', 'param' => 'dexterity'],
            ['name' => 'Аналіз', 'param' => 'intelligence'],
            ['name' => 'Атлетика', 'param' => 'strength'],
            ['name' => 'Виступ', 'param' => 'charisma'],
            ['name' => 'Виживання', 'param' => 'wisdom'],
            ['name' => 'Догляд за тваринами', 'param' => 'wisdom'],
            ['name' => 'Залякування', 'param' => 'charisma'],
            ['name' => 'Інтуїція', 'param' => 'wisdom'],
            ['name' => 'Історія', 'param' => 'intelligence'],
            ['name' => 'Медицина', 'param' => 'wisdom'],
            ['name' => 'Магія', 'param' => 'intelligence'],
            ['name' => 'Непомітність', 'param' => 'dexterity'],
            ['name' => 'Обман', 'param' => 'charisma'],
            ['name' => 'Переконання', 'param' => 'charisma'],
            ['name' => 'Пильність', 'param' => 'wisdom'],
            ['name' => 'Природа', 'param' => 'intelligence'],
            ['name' => 'Релігія', 'param' => 'intelligence'],
            ['name' => 'Спритність рук', 'param' => 'dexterity'],
        ];

        DB::table('skills')->insert($skills);
    }
}
