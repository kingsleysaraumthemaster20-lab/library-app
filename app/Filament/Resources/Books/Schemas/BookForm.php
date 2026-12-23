<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')->relationship('category', 'name')->searchable()->preload()->required(),
            TextInput::make('title')->required(),
            TextInput::make('author')->required(),
            TextInput::make('isbn')->required()->unique(ignoreRecord: true),
            TextInput::make('copies')->numeric()->minValue(0)->default(1)->required(),
            DatePicker::make('published_at'),
            FileUpload::make('cover')->image()->disk('public')->directory('covers')->visibility('public'),
        ]);
    }
}
