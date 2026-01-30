<?php

namespace Tests\Feature;

use App\Filament\Resources\DisciplineResource\Pages\ListDisciplines;
use App\Models\Discipline;
use App\Models\User;
use Database\Factories\DisciplineFactory;
use Database\Factories\UserFactory;
use Webmozart\Assert\Assert;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Livewire\livewire;

test('an admin can delete a discipline from a table action', function () {
    $user = UserFactory::new()->create();
    $discipline = DisciplineFactory::new()->create();

    Assert::isInstanceOf($user, User::class);
    Assert::isInstanceOf($discipline, Discipline::class);

    actingAs($user);

    $user->givePermissionTo('disciplines.list');

    livewire(ListDisciplines::class)
        ->assertTableActionDisabled('delete', $discipline);

    $user->givePermissionTo('disciplines.*');

    livewire(ListDisciplines::class)
        ->callTableAction('delete', $discipline);

    assertDatabaseCount('disciplines', 0);
});
