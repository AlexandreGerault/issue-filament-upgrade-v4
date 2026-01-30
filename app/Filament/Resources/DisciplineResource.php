<?php

namespace App\Filament\Resources;

use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use App\Filament\Resources\DisciplineResource\Pages\CreateDiscipline;
use App\Filament\Resources\DisciplineResource\Pages\EditDiscipline;
use App\Filament\Resources\DisciplineResource\Pages\ListDisciplines;
use App\Models\Discipline;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DisciplineResource extends Resource
{
    protected static ?string $model = Discipline::class;

    protected static ?string $slug = 'disciplines';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string | \BackedEnum | null $navigationIcon = 'fas-book-open';

    public static function getModelLabel(): string
    {
        return __('discipline');
    }

    public static function getPluralModelLabel(): string
    {
        return __('disciplines');
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('disciplines.list') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('disciplines.create') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('disciplines.delete') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('disciplines.edit') ?? false;
    }

    /** @return Field[] */
    public static function schema(): array
    {
        return [
            TextInput::make('name')
                ->label(__('name'))
                ->required(),

            TextInput::make('description')
                ->label(__('description')),

            ColorPicker::make('color')
                ->label(__('color'))
                ->required(),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components(self::schema());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('name'))
                    ->searchable()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([

            ]);
    }

    /**
     * @return array<string, PageRegistration>
     */
    public static function getPages(): array
    {
        return [
            'index' => ListDisciplines::route('/'),
            'create' => CreateDiscipline::route('/create'),
            'edit' => EditDiscipline::route('/{record}/edit'),
        ];
    }

    /**
     * @return string[]
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('data');
    }
}
