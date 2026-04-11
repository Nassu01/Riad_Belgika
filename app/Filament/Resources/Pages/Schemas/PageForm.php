<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Page identity')
                ->schema([
                    TextInput::make('key')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                    TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                    TextInput::make('sort_order')
                        ->numeric()
                        ->default(0),
                    Toggle::make('is_published')
                        ->default(true),
                ])
                ->columns(2),

            Section::make('Main content')
                ->schema([
                    TextInput::make('subtitle.fr')
                        ->label('Label / Subtitle (FR)'),
                    TextInput::make('subtitle.en')
                        ->label('Label / Subtitle (EN)'),
                    TextInput::make('subtitle.ar')
                        ->label('Label / Subtitle (AR)'),

                    TextInput::make('title.fr')
                        ->label('Title (FR)')
                        ->required(),
                    TextInput::make('title.en')
                        ->label('Title (EN)')
                        ->required(),
                    TextInput::make('title.ar')
                        ->label('Title (AR)')
                        ->required(),

                    Textarea::make('content.fr')
                        ->label('Content (FR)')
                        ->rows(6),
                    Textarea::make('content.en')
                        ->label('Content (EN)')
                        ->rows(6),
                    Textarea::make('content.ar')
                        ->label('Content (AR)')
                        ->rows(6),
                ])
                ->columns(3),

            Section::make('Hero / image')
                ->schema([
                    FileUpload::make('hero_image')
                        ->image()
                        ->disk('public')
                        ->directory('pages')
                        ->imageEditor(),
                    TextInput::make('hero_button_link')
                        ->label('Button link')
                        ->maxLength(255),
                ])
                ->columns(2),
        ]);
    }
}
