<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamLevelResource\Pages;
use App\Models\ExamLevel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamLevelResource extends Resource
{
    use \Filament\Resources\Concerns\Translatable;

    protected static ?string $model = ExamLevel::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Exam Levels';
    protected static ?string $navigationGroup = 'J-Cert Features';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('level_code')
                    ->required()
                    ->maxLength(10)
                    ->unique(ignoreRecord: true)
                    ->label('Level Code')
                    ->helperText('e.g., C2, C1, B2, B1, A2.2, A2.1'),
                Forms\Components\Textarea::make('qualification_standard')
                    ->required()
                    ->columnSpanFull()
                    ->label('Qualification Standard')
                    ->helperText('Description of what this level represents'),
                Forms\Components\TextInput::make('jlpt_equivalent')
                    ->maxLength(5)
                    ->label('JLPT Equivalent')
                    ->helperText('e.g., N1, N2, N3, N4, N5'),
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
                Tables\Columns\TextColumn::make('level_code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('qualification_standard')
                    ->limit(50)
                    ->searchable(),
                Tables\Columns\TextColumn::make('jlpt_equivalent')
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
            'index' => Pages\ListExamLevels::route('/'),
            'create' => Pages\CreateExamLevel::route('/create'),
            'edit' => Pages\EditExamLevel::route('/{record}/edit'),
        ];
    }
}
