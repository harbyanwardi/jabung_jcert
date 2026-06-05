<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamSectionResource\Pages;
use App\Models\ExamLevel;
use App\Models\ExamSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamSectionResource extends Resource
{
    use \Filament\Resources\Concerns\Translatable;

    protected static ?string $model = ExamSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Exam Sections & Time';
    protected static ?string $navigationGroup = 'J-Cert Features';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('exam_level_id')
                    ->label('Exam Level')
                    ->options(ExamLevel::query()->pluck('level_code', 'id'))
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('section_name')
                    ->required()
                    ->maxLength(255)
                    ->label('Section Name')
                    ->helperText('e.g., Writing Vocabulary, Listening, Grammar & Reading'),
                Forms\Components\TextInput::make('duration_minutes')
                    ->required()
                    ->numeric()
                    ->label('Duration (Minutes)')
                    ->helperText('e.g., 60, 30, 40'),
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
                Tables\Columns\TextColumn::make('examLevel.level_code')
                    ->label('Exam Level')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('section_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration_minutes')
                    ->label('Duration (mins)')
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
                Tables\Filters\SelectFilter::make('exam_level_id')
                    ->relationship('examLevel', 'level_code')
                    ->label('Exam Level'),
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
            'index' => Pages\ListExamSections::route('/'),
            'create' => Pages\CreateExamSection::route('/create'),
            'edit' => Pages\EditExamSection::route('/{record}/edit'),
        ];
    }
}
