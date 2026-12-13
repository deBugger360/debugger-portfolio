<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('author_name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('author_role')
                    ->label('Role / Title')
                    ->maxLength(255),

                TextInput::make('organization')
                    ->maxLength(255),

                FileUpload::make('avatar')
                    ->label('Profile image')
                    ->image()
                    ->avatar()
                    ->disk('public')
                    ->directory('testimonials'),

                Textarea::make('content')
                    ->label('Testimonial')
                    ->required()
                    ->rows(4)
                    ->maxLength(2000)
                    ->columnSpanFull(),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])
                    ->default('draft')
                    ->required(),

                TextInput::make('sort_order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
            ]);
    }
}
