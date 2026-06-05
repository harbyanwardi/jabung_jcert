<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamLocationResource\Pages;
use App\Models\ExamLocation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamLocationResource extends Resource
{
    use \Filament\Resources\Concerns\Translatable;

    protected static ?string $model = ExamLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationLabel = 'Exam Locations';
    protected static ?string $navigationGroup = 'J-Cert Features';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Location Information')
                    ->schema([
                        Forms\Components\TextInput::make('location_name')
                            ->required()
                            ->maxLength(255)
                            ->label('Location Name')
                            ->helperText('e.g., Universitas Negeri Surabaya'),
                        
                        Forms\Components\TextInput::make('city')
                            ->maxLength(100)
                            ->label('City')
                            ->helperText('e.g., Surabaya'),
                        
                        Forms\Components\TextInput::make('province')
                            ->maxLength(100)
                            ->label('Province')
                            ->helperText('e.g., Jawa Timur'),
                        
                        Forms\Components\TextInput::make('zip_code')
                            ->maxLength(10)
                            ->label('Zip Code'),
                        
                        Forms\Components\Textarea::make('address')
                            ->required()
                            ->columnSpanFull()
                            ->label('Full Address')
                            ->helperText('Full detailed address'),
                        
                        Forms\Components\Textarea::make('description')
                            ->columnSpanFull()
                            ->label('Additional Description'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Contact Information')
                    ->schema([
                        Forms\Components\TextInput::make('contact_person')
                            ->maxLength(255)
                            ->label('Contact Person'),
                        
                        Forms\Components\TextInput::make('phone_number')
                            ->tel()
                            ->maxLength(20)
                            ->label('Phone Number'),
                        
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255)
                            ->label('Email Address'),
                    ])
                    ->columns(3),
                
                Forms\Components\Section::make('Map Information')
                    ->schema([
                        Forms\Components\TextInput::make('latitude')
                            ->numeric()
                            ->step(0.00000001)
                            ->label('Latitude')
                            ->helperText('Use negative for South'),
                        
                        Forms\Components\TextInput::make('longitude')
                            ->numeric()
                            ->step(0.00000001)
                            ->label('Longitude')
                            ->helperText('Use negative for West'),
                        
                        Forms\Components\TextInput::make('map_url')
                            ->url()
                            ->columnSpanFull()
                            ->label('Google Maps URL')
                            ->helperText('Link from Google Maps (maps.app.goo.gl)'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Settings')
                    ->schema([
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->label('Sort Order'),
                        
                        Forms\Components\Toggle::make('is_active')
                            ->default(true)
                            ->label('Active'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('location_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('city')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('contact_person')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone_number')
                    ->icon('heroicon-m-phone'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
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
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExamLocations::route('/'),
            'create' => Pages\CreateExamLocation::route('/create'),
            'edit' => Pages\EditExamLocation::route('/{record}/edit'),
        ];
    }
}
