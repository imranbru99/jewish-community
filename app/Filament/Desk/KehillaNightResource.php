<?php

namespace App\Filament\Desk;

use App\Filament\Desk\KehillaNightResource\Pages;
use App\Models\KehillaNight;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KehillaNightResource extends Resource
{
    protected static ?string $model = KehillaNight::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Community';

    protected static ?string $modelLabel = 'Jewish Community';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('gathering_name')->label('Gathering')->required()->maxLength(180),
                Forms\Components\TextInput::make('host_name')->label('Host')->required()->maxLength(180),
                Forms\Components\DatePicker::make('meets_on')->label('Meets'),
                Forms\Components\TextInput::make('topic_name')->label('Topic')->required()->maxLength(180),
                Forms\Components\Toggle::make('open_new')->label('Open to newcomers'),
                Forms\Components\TextInput::make('seats')->label('Seats')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('gathering_name')->label('Gathering')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('host_name')->label('Host')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('meets_on')->label('Meets')->date()->sortable(),
                Tables\Columns\TextColumn::make('topic_name')->label('Topic')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('open_new')->label('Open to newcomers')->boolean(),
                Tables\Columns\TextColumn::make('seats')->label('Seats')->searchable()->sortable(),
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
