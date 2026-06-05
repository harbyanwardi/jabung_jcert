<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamLocationRoomResource\Pages;
use App\Models\ExamLocation;
use App\Models\ExamLocationRoom;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamLocationRoomResource extends Resource
{
    use \Filament\Resources\Concerns\Translatable;

    protected static ?string $model = ExamLocationRoom::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Exam Rooms';
    protected static ?string $navigationGroup = 'J-Cert Features';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('exam_location_id')
                    ->label('Exam Location')
                    ->options(ExamLocation::query()->pluck('location_name', 'id'))
                    ->required()
                    ->searchable()
                    ->relationship('examLocation', 'location_name'),
                
                Forms\Components\TextInput::make('room_name')
                    ->required()
                    ->maxLength(255)
                    ->label('Room Name')
                    ->helperText('e.g., Laboratorium Bahasa T1, Ruang Perpustakaan'),
                
                Forms\Components\TextInput::make('max_participants')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->label('Maximum Participants')
                    ->helperText('e.g., 32, 60, 200'),
                
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->label('Sort Order'),
                
                Forms\Components\Toggle::make('is_active')
                    ->default(true)
                    ->label('Active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('examLocation.location_name')
                    ->label('Location')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('room_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('max_participants')
                    ->label('Max Participants')
                    ->numeric()
                    ->sortable(),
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
                Tables\Filters\SelectFilter::make('exam_location_id')
                    ->relationship('examLocation', 'location_name')
                    ->label('Location'),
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
            'index' => Pages\ListExamLocationRooms::route('/'),
            'create' => Pages\CreateExamLocationRoom::route('/create'),
            'edit' => Pages\EditExamLocationRoom::route('/{record}/edit'),
        ];
    }
}
