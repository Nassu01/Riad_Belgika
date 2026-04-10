<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('General Branding')
                ->description('Update the main identity used across the website.')
                ->schema([
                    TextInput::make('site_name')
                        ->label('Site name')
                        ->maxLength(255)
                        ->required(),

                    FileUpload::make('logo')
                        ->label('Navbar logo')
                        ->image()
                        ->disk('public')
                        ->directory('settings')
                        ->imageEditor()
                        ->helperText('Displayed in the website header and admin panel.'),

                    FileUpload::make('footer_logo')
                        ->label('Footer logo')
                        ->image()
                        ->disk('public')
                        ->directory('settings')
                        ->imageEditor()
                        ->helperText('Displayed only in the website footer.'),

                    FileUpload::make('favicon')
                        ->label('Favicon')
                        ->image()
                        ->disk('public')
                        ->directory('settings')
                        ->imageEditor(),
                ])
                ->columns(2),

            Section::make('Site Tagline')
                ->description('Short presentation text shown in the hero and footer.')
                ->schema([
                    TextInput::make('site_tagline.fr')
                        ->label('Tagline (FR)'),
                    TextInput::make('site_tagline.en')
                        ->label('Tagline (EN)'),
                    TextInput::make('site_tagline.ar')
                        ->label('Tagline (AR)'),
                ])
                ->columns(3),

            Section::make('Navbar Links')
                ->description('Create, reorder, edit, or remove the links shown in the header.')
                ->schema([
                    Repeater::make('navbar_links')
                        ->label('Navbar menu items')
                        ->schema([
                            TextInput::make('label')
                                ->label('Label')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('url')
                                ->label('URL')
                                ->required()
                                ->maxLength(255)
                                ->helperText('Example: /, /rooms, /about/story, /contact, or #contact'),
                        ])
                        ->columns(2)
                        ->reorderable()
                        ->collapsible()
                        ->cloneable()
                        ->defaultItems(0),
                ]),

            Section::make('Footer Content')
                ->description('Manage footer links and footer text separately.')
                ->schema([
                    Repeater::make('footer_links')
                        ->label('Footer links')
                        ->schema([
                            TextInput::make('label')
                                ->label('Label')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('url')
                                ->label('URL')
                                ->required()
                                ->maxLength(255),
                        ])
                        ->columns(2)
                        ->reorderable()
                        ->collapsible()
                        ->cloneable()
                        ->defaultItems(0),

                    Textarea::make('footer_text.fr')
                        ->label('Footer text (FR)')
                        ->rows(3),
                    Textarea::make('footer_text.en')
                        ->label('Footer text (EN)')
                        ->rows(3),
                    Textarea::make('footer_text.ar')
                        ->label('Footer text (AR)')
                        ->rows(3),
                ])
                ->columns(1),

            Section::make('Reservation Links')
                ->description('Booking channels and WhatsApp shortcut.')
                ->schema([
                    TextInput::make('airbnb_url')
                        ->label('Airbnb URL')
                        ->url()
                        ->maxLength(255),
                    TextInput::make('booking_url')
                        ->label('Booking URL')
                        ->url()
                        ->maxLength(255),
                    TextInput::make('whatsapp_number')
                        ->label('WhatsApp number')
                        ->maxLength(255),
                    Textarea::make('whatsapp_message')
                        ->label('WhatsApp message')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Contact Information')
                ->schema([
                    TextInput::make('contact_email')
                        ->label('Contact email')
                        ->email()
                        ->maxLength(255),
                    TextInput::make('contact_phone')
                        ->label('Contact phone')
                        ->tel()
                        ->maxLength(255),
                    Textarea::make('contact_address')
                        ->label('Contact address')
                        ->rows(3),
                    TextInput::make('google_maps_url')
                        ->label('Google Maps URL')
                        ->url()
                        ->maxLength(255),
                    TextInput::make('instagram_url')
                        ->label('Instagram URL')
                        ->url()
                        ->maxLength(255),
                    TextInput::make('facebook_url')
                        ->label('Facebook URL')
                        ->url()
                        ->maxLength(255),
                ])
                ->columns(2),

            Section::make('SEO Defaults')
                ->description('Default metadata used on the website.')
                ->schema([
                    TextInput::make('default_meta_title.fr')
                        ->label('Meta title (FR)'),
                    TextInput::make('default_meta_title.en')
                        ->label('Meta title (EN)'),
                    TextInput::make('default_meta_title.ar')
                        ->label('Meta title (AR)'),
                    Textarea::make('default_meta_description.fr')
                        ->label('Meta description (FR)')
                        ->rows(3),
                    Textarea::make('default_meta_description.en')
                        ->label('Meta description (EN)')
                        ->rows(3),
                    Textarea::make('default_meta_description.ar')
                        ->label('Meta description (AR)')
                        ->rows(3),
                ])
                ->columns(3),
        ]);
    }
}
