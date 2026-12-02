<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LangarDayResource\Pages;
use App\Models\LangarDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LangarDayResource extends Resource
{
    protected static ?string $model = LangarDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Langar';

    protected static ?string $modelLabel = 'Langar Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('service_label')->label('Service')->required()->maxLength(180),
                Forms\Components\DatePicker::make('served_on')->label('Served'),
                Forms\Components\TextInput::make('menu_name')->label('Menu')->required()->maxLength(180),
                Forms\Components\TextInput::make('plates')->label('Plates')->numeric(),
                Forms\Components\TextInput::make('seva_lead')->label('Seva lead')->required()->maxLength(180),
                Forms\Components\Toggle::make('ran_short')->label('Ran short'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('service_label')->label('Service')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('served_on')->label('Served')->date()->sortable(),
                Tables\Columns\TextColumn::make('menu_name')->label('Menu')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('plates')->label('Plates')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('seva_lead')->label('Seva lead')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('ran_short')->label('Ran short')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
