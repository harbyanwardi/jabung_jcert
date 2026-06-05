<?php

namespace App\Filament\Resources;

use App\Models\RegistrationGuide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RegistrationGuideResource extends Resource
{
    protected static ?string $model = RegistrationGuide::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $group = 'Registration Management';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Guide Information')
                    ->schema([
                        Forms\Components\TextInput::make('step_number')
                            ->label('Step Number')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10)
                            ->unique(ignoreRecord: true)
                            ->helperText('Step 1-5 for registration process'),

                        Forms\Components\Tabs::make('Translations')
                            ->tabs([
                                Forms\Components\Tabs\Tab::make('Bahasa Indonesia')
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->label('Title')
                                            ->required()
                                            ->maxLength(255)
                                            ->afterStateHydrated(function (Forms\Components\TextInput $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('title', 'id'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('title') ?? [];
                                                    $translations['id'] = $state;
                                                    return $translations;
                                                }
                                                return ['id' => $state];
                                            }),

                                        Forms\Components\Textarea::make('description')
                                            ->label('Description')
                                            ->rows(4)
                                            ->afterStateHydrated(function (Forms\Components\Textarea $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('description', 'id'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('description') ?? [];
                                                    $translations['id'] = $state;
                                                    return $translations;
                                                }
                                                return ['id' => $state];
                                            }),

                                        Forms\Components\Textarea::make('instructions')
                                            ->label('Detailed Instructions')
                                            ->rows(5)
                                            ->afterStateHydrated(function (Forms\Components\Textarea $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('instructions', 'id'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('instructions') ?? [];
                                                    $translations['id'] = $state;
                                                    return $translations;
                                                }
                                                return ['id' => $state];
                                            }),
                                    ]),

                                Forms\Components\Tabs\Tab::make('English')
                                    ->schema([
                                        Forms\Components\TextInput::make('title_en')
                                            ->label('Title')
                                            ->required()
                                            ->maxLength(255)
                                            ->afterStateHydrated(function (Forms\Components\TextInput $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('title', 'en'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('title') ?? [];
                                                    $translations['en'] = $state;
                                                    return $translations;
                                                }
                                                return ['en' => $state];
                                            }),

                                        Forms\Components\Textarea::make('description_en')
                                            ->label('Description')
                                            ->rows(4)
                                            ->afterStateHydrated(function (Forms\Components\Textarea $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('description', 'en'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('description') ?? [];
                                                    $translations['en'] = $state;
                                                    return $translations;
                                                }
                                                return ['en' => $state];
                                            }),

                                        Forms\Components\Textarea::make('instructions_en')
                                            ->label('Detailed Instructions')
                                            ->rows(5)
                                            ->afterStateHydrated(function (Forms\Components\Textarea $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('instructions', 'en'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('instructions') ?? [];
                                                    $translations['en'] = $state;
                                                    return $translations;
                                                }
                                                return ['en' => $state];
                                            }),
                                    ]),

                                Forms\Components\Tabs\Tab::make('日本語')
                                    ->schema([
                                        Forms\Components\TextInput::make('title_ja')
                                            ->label('Title')
                                            ->required()
                                            ->maxLength(255)
                                            ->afterStateHydrated(function (Forms\Components\TextInput $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('title', 'ja'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('title') ?? [];
                                                    $translations['ja'] = $state;
                                                    return $translations;
                                                }
                                                return ['ja' => $state];
                                            }),

                                        Forms\Components\Textarea::make('description_ja')
                                            ->label('Description')
                                            ->rows(4)
                                            ->afterStateHydrated(function (Forms\Components\Textarea $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('description', 'ja'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('description') ?? [];
                                                    $translations['ja'] = $state;
                                                    return $translations;
                                                }
                                                return ['ja' => $state];
                                            }),

                                        Forms\Components\Textarea::make('instructions_ja')
                                            ->label('Detailed Instructions')
                                            ->rows(5)
                                            ->afterStateHydrated(function (Forms\Components\Textarea $component, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $component->state($record->getTranslation('instructions', 'ja'));
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, ?RegistrationGuide $record) {
                                                if ($record) {
                                                    $translations = $record->getTranslations('instructions') ?? [];
                                                    $translations['ja'] = $state;
                                                    return $translations;
                                                }
                                                return ['ja' => $state];
                                            }),
                                    ]),
                            ]),
                    ]),

                Forms\Components\Section::make('Settings')
                    ->schema([
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Lower numbers appear first'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Hide this guide if toggled off'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('step_number')
                    ->label('Step')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\BooleanColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\RegistrationGuideResource\Pages\ListRegistrationGuides::route('/'),
            'create' => \App\Filament\Resources\RegistrationGuideResource\Pages\CreateRegistrationGuide::route('/create'),
            'edit' => \App\Filament\Resources\RegistrationGuideResource\Pages\EditRegistrationGuide::route('/{record}/edit'),
        ];
    }
}
