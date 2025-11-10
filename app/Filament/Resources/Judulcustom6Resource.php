<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Judulcustom6Resource\Pages;
use App\Filament\Resources\Judulcustom6Resource\RelationManagers;
use App\Models\Judulcustom6;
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

class Judulcustom6Resource extends Resource
{
    protected static ?string $model = Judulcustom6::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

        protected static ?string $navigationGroup = "Reviews";

    public static function getnavigationSort(): int
    {
        return 5;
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
                    ->label('Judul Awal'),

                    TextColumn::make('judul_highlight')
                    ->label('Judul Highlight'),

                    TextColumn::make('judul_akhir')
                    ->label('Judul Akhir'),

                    TextColumn::make('highlight_warna')
                    ->label('Warna Highlight'),

                    TextColumn::make('katasetelahjudul')
                    ->label('Kata Setelah Judul'),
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
            'index' => Pages\ListJudulcustom6s::route('/'),
            // 'create' => Pages\CreateJudulcustom6::route('/create'),
            'edit' => Pages\EditJudulcustom6::route('/{record}/edit'),
        ];
    }
}
