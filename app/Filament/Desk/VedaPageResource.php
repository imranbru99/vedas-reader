<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VedaPageResource\Pages;
use App\Models\VedaPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VedaPageResource extends Resource
{
    protected static ?string $model = VedaPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Vedas';

    protected static ?string $modelLabel = 'Vedas Reader';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('hymn_ref')->label('Hymn')->required()->maxLength(180),
                Forms\Components\Select::make('veda_name')->label('Veda')->options(['rig' => 'Rig', 'sama' => 'Sama', 'yajur' => 'Yajur', 'atharva' => 'Atharva'])->required(),
                Forms\Components\DatePicker::make('read_on')->label('Read'),
                Forms\Components\TextInput::make('translation')->label('Translation')->required()->maxLength(180),
                Forms\Components\TextInput::make('marked_line')->label('Marked line')->required()->maxLength(180),
                Forms\Components\Toggle::make('study')->label('Study circle'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hymn_ref')->label('Hymn')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('veda_name')->label('Veda')->badge()->searchable(),
                Tables\Columns\TextColumn::make('read_on')->label('Read')->date()->sortable(),
                Tables\Columns\TextColumn::make('translation')->label('Translation')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('marked_line')->label('Marked line')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('study')->label('Study circle')->boolean(),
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
