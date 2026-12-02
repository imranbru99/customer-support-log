<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SupportLogResource\Pages;
use App\Models\SupportLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SupportLogResource extends Resource
{
    protected static ?string $model = SupportLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationLabel = 'Support log';

    protected static ?string $modelLabel = 'Customer Support Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('customer')->label('Customer')->required()->maxLength(180),
                Forms\Components\Select::make('channel')->label('Channel')->options(['email' => 'Email', 'phone' => 'Phone', 'chat' => 'Chat'])->required(),
                Forms\Components\Textarea::make('issue')->label('Issue')->rows(4)->columnSpanFull(),
                Forms\Components\Textarea::make('reply')->label('Reply')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer')->label('Customer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('channel')->label('Channel')->badge()->searchable(),
                Tables\Columns\TextColumn::make('issue')->label('Issue')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('reply')->label('Reply')->limit(40)->toggleable(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
