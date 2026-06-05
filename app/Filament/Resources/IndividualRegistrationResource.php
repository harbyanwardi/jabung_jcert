<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IndividualRegistrationResource\Pages;
use App\Models\IndividualRegistration;
use App\Models\RegistrationBatch;
use App\Models\ExamLocation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class IndividualRegistrationResource extends Resource
{
    protected static ?string $model = IndividualRegistration::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Individual Registrations';

    protected static ?string $group = 'Registration Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identity & Credentials')
                    ->schema([
                        Forms\Components\Select::make('identity_type')
                            ->options([
                                'ktp' => 'KTP (National ID)',
                                'passport' => 'Passport',
                                'sim' => 'Driver\'s License (SIM)',
                            ])
                            ->default('ktp')
                            ->required(),

                        Forms\Components\TextInput::make('identity_number')
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('full_name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255)
                            ->helperText('Leave empty to keep existing password'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Personal Details')
                    ->schema([
                        Forms\Components\TextInput::make('phone_number')
                            ->tel()
                            ->maxLength(20),

                        Forms\Components\DatePicker::make('date_of_birth')
                            ->native(false),

                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ]),

                        Forms\Components\TextInput::make('nationality')
                            ->default('Indonesian')
                            ->required()
                            ->maxLength(100),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Address Information')
                    ->schema([
                        Forms\Components\TextInput::make('province')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('city')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('address')
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Registration & Exam Details')
                    ->schema([
                        Forms\Components\Select::make('registration_batch_id')
                            ->label('Registration Batch')
                            ->options(RegistrationBatch::pluck('batch_name', 'id'))
                            ->required(),

                        Forms\Components\Select::make('exam_location_id')
                            ->label('Exam Location')
                            ->options(ExamLocation::pluck('location_name', 'id'))
                            ->required(),

                        Forms\Components\DatePicker::make('exam_date')
                            ->native(false)
                            ->helperText('Override exam date if needed'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Status & Payment')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'cancelled' => 'Cancelled',
                                'completed' => 'Completed',
                            ])
                            ->default('pending')
                            ->required(),

                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'pending' => 'Pending',
                                'completed' => 'Completed',
                                'failed' => 'Failed',
                            ])
                            ->default('pending')
                            ->required(),

                        Forms\Components\DateTimePicker::make('payment_date')
                            ->native(false),

                        Forms\Components\DateTimePicker::make('ticket_generated_at')
                            ->native(false),

                        Forms\Components\Textarea::make('notes')
                            ->columnSpanFull()
                            ->rows(3),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('identity_number')
                    ->label('ID / Passport')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('batch.batch_name')
                    ->label('Batch')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('location.location_name')
                    ->label('Location')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\SelectColumn::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled',
                        'completed' => 'Completed',
                    ])
                    ->sortable(),

                Tables\Columns\SelectColumn::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('registration_batch_id')
                    ->label('Batch')
                    ->relationship('batch', 'batch_name'),

                Tables\Filters\SelectFilter::make('exam_location_id')
                    ->label('Location')
                    ->relationship('location', 'location_name'),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled',
                        'completed' => 'Completed',
                    ]),

                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListIndividualRegistrations::route('/'),
            'create' => Pages\CreateIndividualRegistration::route('/create'),
            'edit' => Pages\EditIndividualRegistration::route('/{record}/edit'),
        ];
    }
}
