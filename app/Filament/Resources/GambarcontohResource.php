<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GambarcontohResource\Pages;
use App\Filament\Resources\GambarcontohResource\RelationManagers;
use App\Models\gambarcontoh;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GambarcontohResource extends Resource
{
    protected static ?string $model = gambarcontoh::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Gambar isi buku';

    protected static ?string $navigationGroup = 'Short preview';


        public static function getnavigationSort(): int
    {
        return 5;
    }

        public static ?string $label = 'gambar isi buku';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // FileUpload::make('gambarcontoh')
                //              ->image()
                //               ->directory('uploads/komentar')
                //               ->disk('public')
                //                  ->preserveFilenames() // ⬅ mempertahankan nama file
                //                  ->maxSize(3000)
                //                  ->nullable(),


                 FileUpload::make('gambarcontoh')
                    ->disk('uploadnew')
                    ->directory('') // biarkan kosong supaya langsung ke /uploadnew
                    ->image()
                    ->preserveFilenames()
                    ->visibility('public')
                    ->maxSize(2048),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('gambarcontoh')
                    ->disk('uploadnew')
                    ->height(100),




                //  ImageColumn::make('gambarcontoh')
                //   ->width(200)
                //   ->height(100)
                //   ->disk('public')
                //   ,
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
            'index' => Pages\ListGambarcontohs::route('/'),
            'create' => Pages\CreateGambarcontoh::route('/create'),
            'edit' => Pages\EditGambarcontoh::route('/{record}/edit'),
        ];
    }
}
