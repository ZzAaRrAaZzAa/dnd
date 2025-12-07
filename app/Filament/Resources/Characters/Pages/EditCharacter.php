<?php

namespace App\Filament\Resources\Characters\Pages;

use App\Filament\Resources\Characters\CharacterResource;
use App\Models\CharacterParam;
use App\Models\Skill;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditCharacter extends EditRecord
{
    protected static string $resource = CharacterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['skills']) && is_array($data['skills']) && count($data['skills']) > 1) {
            $skills = Skill::whereIn('id', $data['skills'])->get(['id', 'name', 'param']);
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
                throw ValidationException::withMessages([
                    'skills' => 'Не можна вибрати дві навички з однаковим параметром. Конфліктуючі навички: ' . implode(', ', array_unique($duplicateSkills)),
                ]);
            }
        }

        // Виділяємо дані param
        $this->paramData = [];
        if (isset($data['param'])) {
            $this->paramData = $data['param'];
            unset($data['param']);
        }

        return $data;
    }

    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        $character = parent::handleRecordUpdate($record, $data);
        
        // Оновлюємо character_param після збереження character
        if (!empty($this->paramData)) {
            $this->paramData['character_id'] = $character->id;
            $characterParam = CharacterParam::where('character_id', $character->id)->first();
            
            if ($characterParam) {
                $characterParam->update($this->paramData);
            } else {
                $characterParam = CharacterParam::create($this->paramData);
                $character->update(['param_id' => $characterParam->id]);
            }
        }
        
        return $character;
    }
}
