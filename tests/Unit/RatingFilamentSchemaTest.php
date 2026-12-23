<?php

declare(strict_types=1);

namespace Modules\Rating\Tests\Unit;

use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Tables\Columns\Column;
use Modules\Rating\Filament\Resources\RatingMorphResource\Schemas\RatingMorphForm;
use Modules\Rating\Filament\Resources\RatingMorphResource\Schemas\RatingMorphInfolist;
use Modules\Rating\Filament\Resources\RatingMorphResource\Tables\RatingMorphsTable;
use Modules\Rating\Filament\Resources\RatingResource\Schemas\RatingForm;
use Modules\Rating\Filament\Resources\RatingResource\Schemas\RatingInfolist;
use Modules\Rating\Filament\Resources\RatingResource\Tables\RatingsTable;
use Modules\Rating\Tests\TestCase;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * Convenzione XotBase: gli schema sono array **associativi** — la chiave è il nome del
 * campo e sostituisce la label esplicita. Un array a chiavi numeriche è una regressione,
 * non uno stile diverso.
 *
 * @param  array<array-key, mixed>  $schema
 */
function ratingAssertKeyedSchema(array $schema, string $tipo): void
{
    Assert::assertNotEmpty($schema);

    foreach (array_keys($schema) as $chiave) {
        Assert::assertIsString($chiave, "chiave numerica in {$tipo}");
        Assert::assertNotSame('', $chiave);
    }
}

test('le tabelle espongono colonne indicizzate per campo', function (): void {
    /** @var list<class-string<XotBaseResourceTable>> $classi */
    $classi = [
        RatingsTable::class,
        RatingMorphsTable::class,
    ];

    foreach ($classi as $classe) {
        $tabella = new $classe;
        $colonne = $tabella->getTableColumns();

        ratingAssertKeyedSchema($colonne, $classe);
        Assert::assertContainsOnlyInstancesOf(Column::class, $colonne);
    }
});

test('le tabelle dichiarano filtri e azioni senza esplodere', function (): void {
    /** @var list<class-string<XotBaseResourceTable>> $classi */
    $classi = [
        RatingsTable::class,
        RatingMorphsTable::class,
    ];

    foreach ($classi as $classe) {
        $tabella = new $classe;
        $actionsMethod = new \ReflectionMethod($tabella, 'getTableActions');

        Assert::assertIsArray($tabella->getTableFilters());
        Assert::assertIsArray($actionsMethod->invoke($tabella));
        Assert::assertIsArray($tabella->getTableBulkActions());
    }
});

test('RatingsTable copre i campi anagrafici del rating', function (): void {
    Assert::assertSame(
        ['id', 'title', 'slug', 'rule', 'is_disabled', 'is_readonly', 'order_column', 'created_at', 'updated_at'],
        array_keys((new RatingsTable)->getTableColumns()),
    );
});

test('i form espongono uno schema indicizzato per campo', function (): void {
    $schema = app(RatingForm::class)->getFormSchema();

    ratingAssertKeyedSchema($schema, RatingForm::class);
    Assert::assertContainsOnlyInstancesOf(SchemaComponent::class, $schema);
});

test('RatingMorphForm dichiara i campi della pivot (la lacuna del vecchio stub vuoto e\' colmata)', function (): void {
    $schema = app(RatingMorphForm::class)->getFormSchema();

    Assert::assertNotSame([], $schema);
    ratingAssertKeyedSchema($schema, RatingMorphForm::class);
});

test('gli infolist espongono uno schema indicizzato per campo', function (): void {
    foreach ([app(RatingInfolist::class), app(RatingMorphInfolist::class)] as $infolist) {
        $classe = $infolist::class;
        $schema = $infolist->getInfolistSchema();
        Assert::assertIsArray($schema);
        ratingAssertKeyedSchema($schema, $classe);
    }
});

test('il form del rating dichiara i campi attesi', function (): void {
    Assert::assertSame(
        ['title', 'color', 'rule', 'parent_id', 'flags', 'txt'],
        array_keys(app(RatingForm::class)->getFormSchema()),
    );
});

test('i form usano una sola colonna e nessuno step wizard', function (): void {
    foreach ([app(RatingForm::class), app(RatingMorphForm::class)] as $form) {
        Assert::assertSame(1, $form->getFormColumns());
        Assert::assertSame([], $form->getSteps());
    }
});
