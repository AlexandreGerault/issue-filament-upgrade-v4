# Upgrade Filament to v4 - Deprecation issues - Reproduction repository

In a Laravel Filament v3 project, just test for a resource action like this:

```php
test('an admin can delete a discipline from a table action', function () {
    $admin = AdminFactory::new()->create();
    $discipline = DisciplineFactory::new()->create();

    Assert::isInstanceOf($admin, Admin::class);
    Assert::isInstanceOf($discipline, Discipline::class);

    actingAs($admin, 'admin');

    $admin->givePermissionTo('disciplines.list');

    livewire(ListDisciplines::class)
        ->assertTableActionDisabled('delete', $discipline);

    $admin->givePermissionTo('disciplines.*');

    livewire(ListDisciplines::class)
        ->callTableAction('delete', $discipline);

    assertDatabaseCount('disciplines', 0);
});
```

Then upgrade to filament v4 and you'll see that the code isn't updated. However, changing the code according to the phpdoc deprecated annotation should looks like this:

```php
test('an admin can delete a discipline from a table action', function () {
    $admin = AdminFactory::new()->create();
    $discipline = DisciplineFactory::new()->create();

    Assert::isInstanceOf($admin, Admin::class);
    Assert::isInstanceOf($discipline, Discipline::class);

    actingAs($admin, 'admin');

    $admin->givePermissionTo('disciplines.list');

    livewire(ListDisciplines::class)
        ->assertActionDisabled('delete');

    $admin->givePermissionTo('disciplines.*');

    livewire(ListDisciplines::class)
        ->callAction('delete', $discipline);

    assertDatabaseCount('disciplines', 0);
});
```
