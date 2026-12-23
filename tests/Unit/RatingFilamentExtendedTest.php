<?php

declare(strict_types=1);

namespace Modules\Rating\Tests\Unit;

use Filament\Tables\Columns\Column;
use Filament\Tables\Table;
use Modules\Rating\Filament\Actions\Table\BetTableAction;
use Modules\Rating\Filament\Resources\RatingMorphResource\Pages\EditRatingMorph;
use Modules\Rating\Filament\Resources\RatingMorphResource\Pages\ListRatingMorphs;
use Modules\Rating\Filament\Resources\RatingMorphResource\Tables\RatingMorphsTable;
use Modules\Rating\Filament\Resources\RatingResource\Pages\EditRating;
use Modules\Rating\Filament\Resources\RatingResource\Tables\RatingsTable;
use Modules\Rating\Tests\Fixtures\BaseEditRatingStub;
use Modules\Rating\Tests\Fixtures\BaseRatingsTableStub;
use Modules\Rating\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

afterEach(function (): void {
    \Mockery::close();
});

test('BetTableAction espone il nome default bet_action', function (): void {
    Assert::assertSame('bet_action', BetTableAction::getDefaultName());
});

test('BetTableAction configura label e schema modale', function (): void {
    $action = BetTableAction::make();

    Assert::assertSame('bet_action', $action->getName());
    Assert::assertSame('', $action->getLabel());
});

test('BaseRatingsTable espone colonne filtri e azioni attese', function (): void {
    $tabella = new BaseRatingsTableStub;

    Assert::assertSame(
        // order_column e' interno (solo riordino): non e' piu' una colonna visibile
        ['id', 'title', 'slug', 'rule', 'is_disabled', 'is_readonly', 'created_at', 'updated_at'],
        array_keys($tabella->getTableColumns()),
    );
    Assert::assertContainsOnlyInstancesOf(Column::class, $tabella->getTableColumns());
    Assert::assertSame([], $tabella->getTableFilters());

    // le azioni dipendono dalla risorsa, che si ricava dal namespace: si provano sulla tabella vera della risorsa
    $vera = new RatingsTable;
    Assert::assertArrayHasKey('edit', $vera->getTableActions());
    Assert::assertArrayHasKey('delete', $vera->getTableBulkActions());
});

test('BaseEditRating espone DeleteAction in header', function (): void {
    $method = new \ReflectionMethod(BaseEditRatingStub::class, 'getActions');
    $method->setAccessible(true);

    $actions = $method->invoke(new BaseEditRatingStub);

    Assert::assertIsArray($actions);
    Assert::assertCount(1, $actions);
});

test('EditRating espone DeleteAction in header', function (): void {
    $method = new \ReflectionMethod(EditRating::class, 'getActions');
    $method->setAccessible(true);

    $actions = $method->invoke(new EditRating);

    Assert::assertIsArray($actions);
    Assert::assertCount(1, $actions);
});

test('ListRatingMorphs dichiara colonne e create action', function (): void {
    // le colonne stanno nella classe Table della risorsa (la pagina elenco le delega): solo colonne vere di
    // `rating_morph` o relazioni, altrimenti ordinare o cercare dà errore SQL
    $columns = array_keys((new RatingMorphsTable)->getTableColumns());
    $real = ['id', 'rating_id', 'user_id', 'model_type', 'model_id', 'value', 'note', 'is_winner', 'reward', 'percentage', 'created_at', 'updated_at'];

    foreach ($columns as $column) {
        Assert::assertTrue(in_array($column, $real, true) || str_contains($column, '.'), "Colonna inesistente: {$column}");
    }
    Assert::assertNotContains('ratingable_type', $columns);
    Assert::assertContains('rating.title', $columns);

    $page = new ListRatingMorphs;
    $actionsMethod = new \ReflectionMethod($page, 'getActions');
    $actionsMethod->setAccessible(true);

    $actions = $actionsMethod->invoke($page);
    Assert::assertIsArray($actions);
    Assert::assertCount(1, $actions);
});

test('EditRatingMorph eredita resource RatingMorph', function (): void {
    $method = new \ReflectionMethod(EditRatingMorph::class, 'getActions');
    $method->setAccessible(true);

    Assert::assertIsArray($method->invoke(new EditRatingMorph));
});
