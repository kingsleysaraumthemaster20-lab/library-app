<?php

namespace App\Filament\Resources\Borrowings\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BorrowingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Member')->searchable(),
                TextColumn::make('book.title')->searchable(),
                TextColumn::make('borrowed_at')->date()->sortable(),
                TextColumn::make('due_at')->date()->sortable(),
                TextColumn::make('returned_at')->date()->placeholder('Not yet'),
                TextColumn::make('status')->badge(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
