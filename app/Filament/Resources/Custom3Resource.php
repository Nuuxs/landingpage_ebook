<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Custom3Resource\Pages;
use App\Filament\Resources\Custom3Resource\RelationManagers;
use App\Models\custom3;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Custom3Resource extends Resource
{
    protected static ?string $model = custom3::class;

    protected static ?string $navigationGroup = 'About the author';

        protected static ?string $navigationLabel = 'Isi tentang author';

    public static ?string $label = 'Isi tentang author';

    public static function getnavigationSort(): int
    {
        return 3;
    }


    protected static ?string $navigationIcon = 'heroicon-o-identification';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama')
                ->required()
                ->placeholder('Masukan Nama'),

                TextInput::make('pekerjaan')
                ->required()
                ->placeholder('Masukan pekerjaan'),

                Textarea::make('pragraf1')
                ->required()
                ->placeholder('masukan kata pada pragraf satu'),

                Textarea::make('pragraf2')
                ->required()
                ->placeholder('masukan kata pada pragraf dua'),

                Textarea::make('pragraf3')
                ->required()
                ->placeholder('masukan kata pada pragraf tiga'),

                FileUpload::make('gambar')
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

            TextColumn::make('nama')
                ->searchable(),
            TextColumn::make('pekerjaan'),
            TextColumn::make('pragraf1'),
            TextColumn::make('pragraf2'),
            TextColumn::make('pragraf3'),

            ImageColumn::make('gambar')
            ->disk('uploadnew')
            ->height(100),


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
            'index' => Pages\ListCustom3s::route('/'),
            // 'create' => Pages\CreateCustom3::route('/create'),
            'edit' => Pages\EditCustom3::route('/{record}/edit'),
        ];
    }
}
