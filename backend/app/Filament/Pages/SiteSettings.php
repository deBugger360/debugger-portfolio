<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Configuration';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $title = 'Site Settings & Homepage';

    protected string $view = 'filament.pages.site-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tab::make('Hero')
                            ->schema([
                                TextInput::make('hero_eyebrow')
                                    ->label('Eyebrow / First line')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('hero_headline')
                                    ->label('Gradient headline')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('hero_intro')
                                    ->label('Introduction')
                                    ->rows(3)
                                    ->maxLength(1000)
                                    ->columnSpanFull(),
                                TextInput::make('hero_primary_cta_label')
                                    ->label('Primary CTA label')
                                    ->maxLength(100),
                                TextInput::make('hero_primary_cta_url')
                                    ->label('Primary CTA destination')
                                    ->maxLength(255),
                                TextInput::make('hero_secondary_cta_label')
                                    ->label('Secondary CTA label')
                                    ->maxLength(100),
                                TextInput::make('hero_secondary_cta_url')
                                    ->label('Secondary CTA destination')
                                    ->maxLength(255),
                                TextInput::make('hero_micro_line')
                                    ->label('Micro-line below CTAs')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),

                        Tab::make('CTA & Availability')
                            ->schema([
                                Toggle::make('is_available')
                                    ->label('Available for work')
                                    ->default(true),
                                TextInput::make('availability_text')
                                    ->label('Availability badge text')
                                    ->maxLength(255),
                                TextInput::make('cta_heading')
                                    ->label('CTA banner heading')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Textarea::make('cta_subtitle')
                                    ->label('CTA banner subtitle')
                                    ->rows(2)
                                    ->maxLength(500)
                                    ->columnSpanFull(),
                                TextInput::make('cta_button_label')
                                    ->label('CTA button label')
                                    ->maxLength(100),
                                TextInput::make('cta_button_url')
                                    ->label('CTA button destination')
                                    ->maxLength(255),
                            ])
                            ->columns(2),

                        Tab::make('Identity & Footer')
                            ->schema([
                                TextInput::make('site_title')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('owner_name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('designation')
                                    ->maxLength(255),
                                TextInput::make('contact_email')
                                    ->email()
                                    ->maxLength(255),
                                Textarea::make('short_bio')
                                    ->rows(3)
                                    ->maxLength(1000)
                                    ->columnSpanFull(),
                                TextInput::make('footer_text')
                                    ->maxLength(255),
                                TextInput::make('copyright_year')
                                    ->maxLength(20),
                            ])
                            ->columns(2),

                        Tab::make('Social Links')
                            ->schema([
                                Repeater::make('social_links')
                                    ->schema([
                                        TextInput::make('platform')
                                            ->required()
                                            ->maxLength(100)
                                            ->placeholder('e.g. GitHub'),
                                        TextInput::make('url')
                                            ->required()
                                            ->url()
                                            ->maxLength(255),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(0)
                                    ->reorderable()
                                    ->collapsible(),
                            ]),

                        Tab::make('SEO Defaults')
                            ->schema([
                                TextInput::make('seo_title')
                                    ->maxLength(255),
                                Textarea::make('seo_description')
                                    ->rows(3)
                                    ->maxLength(500),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        SiteSetting::current()->update($state);

        Notification::make()
            ->title('Site settings saved')
            ->success()
            ->send();
    }
}
