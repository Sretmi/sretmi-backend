<?php

namespace App\Filament\Pages;

use App\Settings\SiteSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSiteSettings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $title = 'Site Settings';

    protected static ?int $navigationSort = 1;

    protected static string $settings = SiteSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity & Links')
                    ->columns(2)
                    ->schema([
                        TextInput::make('full_name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(190),
                        TextInput::make('phone')
                            ->maxLength(40),
                        TextInput::make('location')
                            ->maxLength(120),
                        TextInput::make('github_url')
                            ->label('GitHub URL')
                            ->url()
                            ->maxLength(255),
                        TextInput::make('linkedin_url')
                            ->label('LinkedIn URL')
                            ->url()
                            ->maxLength(255),
                        TagsInput::make('skills')
                            ->placeholder('Category: Item 1, Item 2 (press Enter to add)')
                            ->splitKeys([])
                            ->columnSpanFull(),
                        FileUpload::make('og_image_path')
                            ->label('Default OpenGraph Image')
                            ->image()
                            ->disk('public')
                            ->directory('seo')
                            ->maxSize(4096)
                            ->columnSpanFull(),
                    ]),

                Tabs::make('Localized Content')
                    ->tabs([
                        Tab::make('English (Default)')
                            ->schema([
                                TextInput::make('headline.en')
                                    ->label('Headline (EN)')
                                    ->required(),
                                Textarea::make('hero_subtitle.en')
                                    ->label('Hero Subtitle (EN)')
                                    ->rows(2)
                                    ->required(),
                                Textarea::make('about_bio.en')
                                    ->label('About Bio (EN)')
                                    ->rows(5)
                                    ->required(),
                                TextInput::make('seo_title.en')
                                    ->label('SEO Title (EN)')
                                    ->required(),
                                Textarea::make('seo_description.en')
                                    ->label('SEO Description (EN)')
                                    ->rows(2)
                                    ->required(),
                            ]),
                        Tab::make('Turkish')
                            ->schema([
                                TextInput::make('headline.tr')
                                    ->label('Headline (TR)')
                                    ->required(),
                                Textarea::make('hero_subtitle.tr')
                                    ->label('Hero Subtitle (TR)')
                                    ->rows(2)
                                    ->required(),
                                Textarea::make('about_bio.tr')
                                    ->label('About Bio (TR)')
                                    ->rows(5)
                                    ->required(),
                                TextInput::make('seo_title.tr')
                                    ->label('SEO Title (TR)')
                                    ->required(),
                                Textarea::make('seo_description.tr')
                                    ->label('SEO Description (TR)')
                                    ->rows(2)
                                    ->required(),
                            ]),
                    ]),
            ]);
    }
}
