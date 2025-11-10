<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Custom2Resource\Pages;
use App\Filament\Resources\Custom2Resource\RelationManagers;
use App\Models\custom2;
use Filament\Forms;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Custom2Resource extends Resource
{
    protected static ?string $model = custom2::class;

        protected static ?string $navigationLabel = 'Keungulan';

    public static ?string $label = 'Keungulan';

    protected static ?string $navigationGroup = "What you'll learn";

    public static function getnavigationSort(): int
    {
        return 2;
    }




    protected static ?string $navigationIcon = 'heroicon-o-hand-thumb-up';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('icon')
                 ->placeholder('masukan icon dari botstrup icon contoh : bi bi-journal-bookmark'),
                TextInput::make('teksbold')
                ->placeholder('masukan teks bold'),
                TextInput::make('teksbiasa')
                ->placeholder('masukan teks biasa'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('icon'),
                TextColumn::make('teksbold'),
                TextColumn::make('teksbiasa'),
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
            'index' => Pages\ListCustom2s::route('/'),
            'create' => Pages\CreateCustom2::route('/create'),
            'edit' => Pages\EditCustom2::route('/{record}/edit'),
        ];
    }
}
