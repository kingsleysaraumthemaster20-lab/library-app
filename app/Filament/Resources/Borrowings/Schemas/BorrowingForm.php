<?php

namespace App\Filament\Resources\Borrowings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BorrowingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')->relationship('user', 'name')->label('Member')->searchable()->preload()->required(),
            Select::make('book_id')->relationship('book', 'title')->searchable()->preload()->required(),
            DatePicker::make('borrowed_at')->default(now())->required(),
            DatePicker::make('due_at')->default(now()->addWeek())->afterOrEqual('borrowed_at')->required(),
            DatePicker::make('returned_at')->afterOrEqual('borrowed_at'),
            Select::make('status')
                ->options(['borrowed' => 'Borrowed', 'returned' => 'Returned', 'overdue' => 'Overdue'])
                ->default('borrowed')
                ->required(),
        ]);
    }
}
