<?php

namespace Gcorpllc\Messto\Filament\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Gcorpllc\Messto\Models\MesstoMessage;

class MesstoMessageResource extends Resource
{
    protected static ?string $model = MesstoMessage::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'Messto';
    protected static ?string $label = 'Message Logs';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('recipient')->readOnly(),
                Forms\Components\Textarea::make('content')->readOnly(),
                Forms\Components\TextInput::make('driver')->readOnly(),
                Forms\Components\TextInput::make('status')->readOnly(),
                Forms\Components\TextInput::make('tracking_code')->readOnly(),
                Forms\Components\DateTimePicker::make('sent_at')->readOnly(),
                Forms\Components\KeyValue::make('response')->readOnly(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('recipient')->searchable(),
                Tables\Columns\TextColumn::make('content')->limit(50),
                Tables\Columns\TextColumn::make('driver')->badge(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'sent' => 'success',
                        'failed' => 'danger',
                        'pending' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('tracking_code'),
                Tables\Columns\TextColumn::make('sent_at')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'sent' => 'Sent',
                        'failed' => 'Failed',
                        'pending' => 'Pending',
                    ]),
                Tables\Filters\SelectFilter::make('driver')
                    ->options([
                        'melipayamak' => 'MeliPayamak',
                        'kavenegar' => 'Kavenegar',
                        'farazsms' => 'FarazSMS',
                        'ghasedak' => 'Ghasedak',
                        'twilio' => 'Twilio',
                        'vonage' => 'Vonage',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMesstoMessages::route('/'),
        ];
    }
}
