<?php

namespace App\Filament\Resources\DisciplineResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\DisciplineResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDiscipline extends EditRecord
{
    protected static string $resource = DisciplineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
