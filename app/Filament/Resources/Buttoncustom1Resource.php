<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Buttoncustom1Resource\Pages;
use App\Filament\Resources\Buttoncustom1Resource\RelationManagers;
use App\Models\buttoncustom1;
use Filament\Forms;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Buttoncustom1Resource extends Resource
{
    protected static ?string $model = buttoncustom1::class;

    protected static ?string $navigationIcon = 'heroicon-o-cursor-arrow-rays';

    protected static ?string $navigationGroup = "Tampilan Atas";

    public static function getnavigationSort(): int
    {
        return 2;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('teks_button')
                    ->required()
                    ->placeholder('Masukan Teks Button'),
                ColorPicker::make('warna_button')
                    ->placeholder('Masukan Warna Button'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teks_button')
                ->label('Teks Button'),
                TextColumn::make('warna_button')
                ->label('Warna Button'),
            ])
            ->filters([
                //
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
            'index' => Pages\ListButtoncustom1s::route('/'),
            'create' => Pages\CreateButtoncustom1::route('/create'),
            'edit' => Pages\EditButtoncustom1::route('/{record}/edit'),
        ];
    }
}
