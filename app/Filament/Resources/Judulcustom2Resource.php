<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Judulcustom2Resource\Pages;
use App\Filament\Resources\Judulcustom2Resource\RelationManagers;
use App\Models\judulcustom2;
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

class Judulcustom2Resource extends Resource
{
    protected static ?string $model = judulcustom2::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = "What you'll learn";

    public static function getnavigationSort(): int
    {
        return 1;
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('judulawal')
                    ->required()
                    ->placeholder('Judul Awal'),

                TextInput::make('judul_highlight')
                    ->placeholder('Judul Highlight'),

                TextInput::make('judul_akhir')
                ->placeholder('Judul Akhir'),

                ColorPicker::make('highlight_warna')
                ->default('#000000')
                ->placeholder('Warna Highlight'),

                TextInput::make('katasetelahjudul')
                ->placeholder('Kata Setelah Judul')
                ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judulawal')
                    ->label('Judul Awal')
                    ->placeholder('Masukkan Judul Awal'),

                    TextColumn::make('judul_highlight')
                    ->label('Judul Highlight')
                    ->placeholder('Masukkan Judul Highlight'),

                    TextColumn::make('judul_akhir')
                    ->label('Masukkan Judul Akhir')
                    ,

                    TextColumn::make('highlight_warna')
                    ->label('Warna Highlight')
                    ->placeholder('Masukkan Warna Highlight'),

                    TextColumn::make('katasetelahjudul')
                    ->label('Kata Setelah Judul')
                    ->placeholder('Masukkan Kata Setelah Judul'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListJudulcustom2s::route('/'),
            // 'create' => Pages\CreateJudulcustom2::route('/create'),
            'edit' => Pages\EditJudulcustom2::route('/{record}/edit'),
        ];
    }
}
