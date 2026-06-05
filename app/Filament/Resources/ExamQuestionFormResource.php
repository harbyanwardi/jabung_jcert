<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamQuestionFormResource\Pages;
use App\Models\ExamQuestionForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamQuestionFormResource extends Resource
{
    use \Filament\Resources\Concerns\Translatable;

    protected static ?string $model = ExamQuestionForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Exam Question Forms';
    protected static ?string $navigationGroup = 'J-Cert Features';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('type_name')
                    ->required()
                    ->maxLength(255)
                    ->label('Type Name')
                    ->helperText('e.g., Listening, Writing, Grammar, etc.'),
                Forms\Components\TextInput::make('japanese_name')
                    ->required()
                    ->maxLength(255)
                    ->label('Japanese Name')
                    ->helperText('e.g., 聴解, 文字・語彙・文法, 社会文化'),
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->columnSpanFull()
                    ->label('Description')
                    ->helperText('Detailed description of this exam form'),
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
                Tables\Columns\TextColumn::make('type_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('japanese_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->limit(50)
                    ->searchable(),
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
            'index' => Pages\ListExamQuestionForms::route('/'),
            'create' => Pages\CreateExamQuestionForm::route('/create'),
            'edit' => Pages\EditExamQuestionForm::route('/{record}/edit'),
        ];
    }
}
