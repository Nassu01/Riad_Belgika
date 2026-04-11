<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Content')
                ->schema([
                    TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    TextInput::make('sort_order')
                        ->numeric()
                        ->default(0),

                    Toggle::make('is_published')
                        ->default(true),

                    TextInput::make('title.fr')
                        ->label('Title (FR)')
                        ->required(),
                    TextInput::make('title.en')
                        ->label('Title (EN)')
                        ->required(),
                    TextInput::make('title.ar')
                        ->label('Title (AR)')
                        ->required(),

                    Textarea::make('short_description.fr')
                        ->label('Short description (FR)')
                        ->rows(3),
                    Textarea::make('short_description.en')
                        ->label('Short description (EN)')
                        ->rows(3),
                    Textarea::make('short_description.ar')
                        ->label('Short description (AR)')
                        ->rows(3),

                    Textarea::make('description.fr')
                        ->label('Description (FR)')
                        ->rows(5),
                    Textarea::make('description.en')
                        ->label('Description (EN)')
                        ->rows(5),
                    Textarea::make('description.ar')
                        ->label('Description (AR)')
                        ->rows(5),
                ])
                ->columns(3),

            Section::make('Media')
                ->schema([
                    FileUpload::make('featured_image')
                        ->image()
                        ->disk('public')
                        ->directory('experiences')
                        ->imageEditor(),
                ]),
        ]);
    }
}
