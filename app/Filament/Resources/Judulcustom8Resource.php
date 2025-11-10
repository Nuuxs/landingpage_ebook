<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Judulcustom8Resource\Pages;
use App\Filament\Resources\Judulcustom8Resource\RelationManagers;
use App\Models\Judulcustom8;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Judulcustom8Resource extends Resource
{
    protected static ?string $model = Judulcustom8::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = "We've got answers";

    public static function getnavigationSort(): int
    {
        return 7;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                    TextInput::make('judulawal')
                    ->required()
                    ->placeholder('Judul Awal'),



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
            'index' => Pages\ListJudulcustom8s::route('/'),
            // 'create' => Pages\CreateJudulcustom8::route('/create'),
            'edit' => Pages\EditJudulcustom8::route('/{record}/edit'),
        ];
    }
}
