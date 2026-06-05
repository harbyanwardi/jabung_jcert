<?php

namespace App\Filament\Resources;

use App\Models\RegistrationBatch;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RegistrationBatchResource extends Resource
{
    protected static ?string $model = RegistrationBatch::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $group = 'Registration Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'batch_name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Batch Information')
                    ->schema([
                        Forms\Components\TextInput::make('batch_number')
                            ->label('Batch Number')
                            ->required()
                            ->numeric()
                            ->unique(ignoreRecord: true)
                            ->helperText('e.g., 1, 2, 3'),

                        Forms\Components\TextInput::make('batch_name')
                            ->label('Batch Name (ID)')
                            ->required()
                            ->maxLength(255)
                            ->helperText('e.g., Periode 1 (Maret)'),

                        Forms\Components\TextInput::make('batch_name_en')
                            ->label('Batch Name (EN)')
                            ->required()
                            ->maxLength(255)
                            ->helperText('e.g., Period 1 (March)'),

                        Forms\Components\TextInput::make('batch_name_ja')
                            ->label('Batch Name (JA)')
                            ->required()
                            ->maxLength(255)
                            ->helperText('e.g., 第1回（3月）'),

                        Forms\Components\Textarea::make('description')
                            ->label('Description (ID)')
                            ->rows(3),

                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->rows(3),

                        Forms\Components\Textarea::make('description_ja')
                            ->label('Description (JA)')
                            ->rows(3),
                    ]),

                Forms\Components\Section::make('Important Dates')
                    ->schema([
                        Forms\Components\DatePicker::make('registration_start_date')
                            ->label('Registration Opens')
                            ->required()
                            ->native(false),

                        Forms\Components\DatePicker::make('registration_end_date')
                            ->label('Registration Closes')
                            ->required()
                            ->native(false),

                        Forms\Components\DatePicker::make('exam_date')
                            ->label('Exam Date')
                            ->required()
                            ->native(false),
                    ]),

                Forms\Components\Section::make('Capacity & Fee')
                    ->schema([
                        Forms\Components\TextInput::make('max_participants')
                            ->label('Max Participants')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(1000),

                        Forms\Components\TextInput::make('current_participants')
                            ->label('Current Registrations')
                            ->numeric()
                            ->minValue(0)
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Updated automatically from registration system'),

                        Forms\Components\TextInput::make('fee_amount')
                            ->label('Registration Fee')
                            ->numeric()
                            ->step('0.01')
                            ->prefix('IDR')
                            ->nullable(),
                    ]),

                Forms\Components\Section::make('Requirements & Documents')
                    ->schema([
                        Forms\Components\Textarea::make('requirements')
                            ->label('Requirements (ID)')
                            ->rows(4)
                            ->helperText('e.g., Indonesian citizens, age 15+, etc.'),

                        Forms\Components\Textarea::make('requirements_en')
                            ->label('Requirements (EN)')
                            ->rows(4),

                        Forms\Components\Textarea::make('requirements_ja')
                            ->label('Requirements (JA)')
                            ->rows(4),

                        Forms\Components\Textarea::make('document_checklist')
                            ->label('Document Checklist (ID)')
                            ->rows(4)
                            ->helperText('List required documents: ID card, passport, etc.'),

                        Forms\Components\Textarea::make('document_checklist_en')
                            ->label('Document Checklist (EN)')
                            ->rows(4),

                        Forms\Components\Textarea::make('document_checklist_ja')
                            ->label('Document Checklist (JA)')
                            ->rows(4),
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
                            ->helperText('Hide this batch if toggled off'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('batch_number')
                    ->label('Batch #')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('batch_name')
                    ->label('Batch Name')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('registration_start_date')
                    ->label('Reg. Opens')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('registration_end_date')
                    ->label('Reg. Closes')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('exam_date')
                    ->label('Exam Date')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('current_participants')
                    ->label('Registrations')
                    ->formatStateUsing(function ($state, $record) {
                        return "{$state} / {$record->max_participants}";
                    })
                    ->numeric(),

                Tables\Columns\TextColumn::make('fee_amount')
                    ->label('Fee')
                    ->money('idr')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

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
            'index' => \App\Filament\Resources\RegistrationBatchResource\Pages\ListRegistrationBatches::route('/'),
            'create' => \App\Filament\Resources\RegistrationBatchResource\Pages\CreateRegistrationBatch::route('/create'),
            'edit' => \App\Filament\Resources\RegistrationBatchResource\Pages\EditRegistrationBatch::route('/{record}/edit'),
        ];
    }
}
