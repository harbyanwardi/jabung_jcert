<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IndividualRegistrationResource\Pages;
use App\Models\IndividualRegistration;
use App\Models\RegistrationBatch;
use App\Models\ExamLocation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Placeholder;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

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
                            ->nullable()
                            ->placeholder('— Pilih Batch —'),

                        Forms\Components\Select::make('exam_location_id')
                            ->label('Exam Location')
                            ->options(ExamLocation::pluck('location_name', 'id'))
                            ->nullable()
                            ->placeholder('— Pilih Lokasi —'),

                        Forms\Components\DatePicker::make('exam_date')
                            ->native(false)
                            ->helperText('Override exam date if needed'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Status & Payment')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending'   => 'Pending',
                                'confirmed' => 'Confirmed',
                                'cancelled' => 'Cancelled',
                                'completed' => 'Completed',
                            ])
                            ->default('pending')
                            ->required(),

                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'pending'   => 'Pending',
                                'completed' => 'Completed',
                                'failed'    => 'Failed',
                            ])
                            ->default('pending')
                            ->required(),

                        Forms\Components\Select::make('payment_verification_status')
                            ->label('Payment Proof Status')
                            ->options([
                                'not_uploaded' => 'Not Uploaded',
                                'uploaded'     => 'Uploaded (Pending Review)',
                                'verified'     => 'Verified',
                                'rejected'     => 'Rejected',
                            ])
                            ->default('not_uploaded'),

                        Forms\Components\TextInput::make('payment_amount')
                            ->label('Payment Amount')
                            ->helperText('e.g. 350000'),

                        Forms\Components\DateTimePicker::make('payment_date')
                            ->native(false),

                        Forms\Components\DateTimePicker::make('payment_proof_uploaded_at')
                            ->label('Proof Uploaded At')
                            ->native(false)
                            ->disabled(),

                        Forms\Components\TextInput::make('payment_proof_name')
                            ->label('Participant Name (on proof)')
                            ->disabled(),

                        Placeholder::make('payment_proof_preview')
                            ->label('Payment Proof (uploaded by user)')
                            ->columnSpanFull()
                            ->content(function ($record): HtmlString {
                                if (!$record || !$record->payment_proof) {
                                    return new HtmlString('<p class="text-gray-400 italic text-sm">No payment proof uploaded yet.</p>');
                                }

                                $path = $record->payment_proof;
                                $url  = Storage::disk('public')->url($path);
                                $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));

                                if ($ext === 'pdf') {
                                    return new HtmlString(
                                        '<a href="' . $url . '" target="_blank" 
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-red-50 border border-red-200 text-red-700 font-medium text-sm hover:bg-red-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd" />
                                            </svg>
                                            Buka File PDF Bukti Pembayaran
                                        </a>'
                                    );
                                }

                                // Image (jpg/png)
                                return new HtmlString(
                                    '<div class="space-y-2">
                                        <img src="' . $url . '" 
                                             alt="Payment Proof" 
                                             class="max-w-md rounded-lg border border-gray-200 shadow-sm cursor-pointer"
                                             onclick="window.open(\'' . $url . '\', \'_blank\')"
                                             style="max-height: 400px; object-fit: contain;"
                                             title="Klik untuk memperbesar" />
                                        <p class="text-xs text-gray-500">
                                            <a href="' . $url . '" target="_blank" class="text-blue-600 hover:underline">🔗 Buka gambar di tab baru</a>
                                        </p>
                                    </div>'
                                );
                            }),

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
