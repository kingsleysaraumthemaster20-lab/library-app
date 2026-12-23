<?php

namespace App\Filament\Resources\Books\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')->disk('public'),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('author')->searchable(),
                TextColumn::make('category.name')->badge(),
                TextColumn::make('isbn'),
                TextColumn::make('copies')->sortable(),
                TextColumn::make('published_at')->date(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
