<?php

namespace Gcorpllc\Messto\Filament\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Gcorpllc\Messto\Models\MesstoGateway;
use Gcorpllc\Messto\GatewayManager;

class MesstoGatewayResource extends Resource
{
    protected static ?string $model = MesstoGateway::class;
    protected static ?string $navigationIcon = 'heroicon-o-adjustments-vertical';
    protected static ?string $navigationGroup = 'Messto';
    protected static ?string $label = 'Gateway';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('driver')
                            ->options([
                                'melipayamak' => 'MeliPayamak',
                                'kavenegar' => 'Kavenegar',
                                'farazsms' => 'FarazSMS',
                                'ghasedak' => 'Ghasedak',
                                'smsir' => 'SMS.ir',
                                'twilio' => 'Twilio',
                                'vonage' => 'Vonage',
                                'log' => 'Log Driver',
                            ])
                            ->required()
                            ->reactive(),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                        Forms\Components\Toggle::make('is_default')
                            ->default(false),
                    ])->columns(2),

                Forms\Components\Section::make('Settings')
                    ->schema(fn (Forms\Get $get) => match ($get('driver')) {
                        'melipayamak' => [
                            Forms\Components\TextInput::make('settings.username')->required(),
                            Forms\Components\TextInput::make('settings.password')->password()->required(),
                            Forms\Components\TextInput::make('settings.from')->required(),
                            Forms\Components\TextInput::make('settings.otp_pattern_id'),
                        ],
                        'kavenegar' => [
                            Forms\Components\TextInput::make('settings.api_key')->required(),
                            Forms\Components\TextInput::make('settings.from')->required(),
                            Forms\Components\TextInput::make('settings.otp_template'),
                        ],
                        'farazsms' => [
                            Forms\Components\TextInput::make('settings.username')->required(),
                            Forms\Components\TextInput::make('settings.password')->password()->required(),
                            Forms\Components\TextInput::make('settings.from')->required(),
                            Forms\Components\TextInput::make('settings.otp_pattern_code'),
                        ],
                        'ghasedak' => [
                            Forms\Components\TextInput::make('settings.api_key')->required(),
                            Forms\Components\TextInput::make('settings.from')->required(),
                            Forms\Components\TextInput::make('settings.otp_template'),
                        ],
                        'smsir' => [
                            Forms\Components\TextInput::make('settings.api_key')->required(),
                            Forms\Components\TextInput::make('settings.from')->required(),
                            Forms\Components\TextInput::make('settings.otp_template_id'),
                        ],
                        'twilio' => [
                            Forms\Components\TextInput::make('settings.account_sid')->required(),
                            Forms\Components\TextInput::make('settings.auth_token')->password()->required(),
                            Forms\Components\TextInput::make('settings.from')->required(),
                        ],
                        'vonage' => [
                            Forms\Components\TextInput::make('settings.api_key')->required(),
                            Forms\Components\TextInput::make('settings.api_secret')->password()->required(),
                            Forms\Components\TextInput::make('settings.from')->required(),
                        ],
                        'log' => [],
                        default => [
                            Forms\Components\Placeholder::make('info')->content('Please select a driver first.'),
                        ],
                    })
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('driver')->badge(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\IconColumn::make('is_default')->boolean(),
                Tables\Columns\TextColumn::make('balance')
                    ->label('Balance')
                    ->getStateUsing(function (MesstoGateway $record) {
                        try {
                            return app(GatewayManager::class)->driver($record->driver, $record->settings)->getBalance();
                        } catch (\Exception $e) {
                            return 'Error';
                        }
                    }),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->filters([])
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMesstoGateways::route('/'),
            'create' => Pages\CreateMesstoGateway::route('/create'),
            'edit' => Pages\EditMesstoGateway::route('/{record}/edit'),
        ];
    }
}
