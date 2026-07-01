<?php

namespace App\Filament\Resources\LinkResource\RelationManagers;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Model;

class VisitsRelationManager extends RelationManager
{
    protected static string $relationship = 'visits';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Visited at')
                    ->dateTime(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
