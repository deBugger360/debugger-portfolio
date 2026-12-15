<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        function (Get $get, Set $set, ?string $old, ?string $state): void {
                            if (($get('slug') ?? '') !== Str::slug($old ?? '')) {
                                return;
                            }

                            $set('slug', Str::slug($state ?? ''));
                        }
                    ),

                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                Textarea::make('excerpt')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                RichEditor::make('body')
                    ->columnSpanFull(),

                FileUpload::make('cover_image')
                    ->image()
                    ->disk('public')
                    ->directory('articles'),

                TextInput::make('external_url')
                    ->label('External URL (e.g. dev.to)')
                    ->url()
                    ->maxLength(255),

                TextInput::make('category')
                    ->maxLength(255),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])
                    ->default('draft')
                    ->required(),

                Toggle::make('is_featured')
                    ->label('Featured article')
                    ->default(false),

                TextInput::make('reaction_count')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),

                TextInput::make('sort_order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),

                DateTimePicker::make('published_at')
                    ->seconds(false),

                Section::make('SEO & Metadata')
                    ->collapsed()
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('seo_title')
                            ->maxLength(255),
                        Textarea::make('seo_description')
                            ->rows(2)
                            ->maxLength(500),
                        TextInput::make('canonical_url')
                            ->url()
                            ->maxLength(255),
                    ]),
            ]);
    }
}
