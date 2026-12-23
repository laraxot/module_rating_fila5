<?php

declare(strict_types=1);

namespace Modules\Rating\Filament\Resources\RatingMorphResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class RatingMorphsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'id' => TextColumn::make('id')->sortable()->searchable(),
            // titolo della voce (relazione `rating`); prima `rating`, `ratingable_type` e `ratingable_id`: colonne che
            // `rating_morph` non ha, quindi ordinare o cercare dava errore SQL
            'rating.title' => TextColumn::make('rating.title')->searchable(),
            'rating_id' => TextColumn::make('rating_id')->sortable(),
            'user_id' => TextColumn::make('user_id')->searchable()->sortable(),
            'model_type' => TextColumn::make('model_type')->searchable()->sortable(),
            'model_id' => TextColumn::make('model_id')->searchable()->sortable(),
            'value' => TextColumn::make('value')->sortable(),
            'note' => TextColumn::make('note')->searchable(),
            'is_winner' => TextColumn::make('is_winner')->badge()->sortable(),
            'reward' => TextColumn::make('reward'),
            'percentage' => TextColumn::make('percentage')->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
