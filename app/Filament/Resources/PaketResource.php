<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaketResource\Pages;
use App\Filament\Resources\PaketResource\RelationManagers;
use App\Models\Paket;
use Filament\Forms;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PaketResource extends Resource
{
    protected static ?string $model = Paket::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
        protected static ?string $navigationLabel = 'Paket harga';
    public static ?string $label = 'paket harga';

    protected static ?string $navigationGroup = 'Buy the book';

        public static function getnavigationSort(): int
    {
        return 7;
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            TextInput::make('judul')
                ->required()
                ->placeholder('Masukan Judul'),

            TextInput::make('subjudul')
                ->required()
                ->placeholder('Masukan Sub Judul'),

            TextInput::make('harga')
                ->numeric()
                ->required()
                ->placeholder('Masukan Harga'),

            TextInput::make('show_vat')
                ->placeholder('masukan VAT atau Tidak'),

            TextInput::make('label_tombol')
                ->required()
                ->placeholder('masukan label tombol'),

            ColorPicker::make('warna_tombol')
                ->default('#000000')
                ->placeholder('Warna Tombol'),

            Repeater::make('fitur')
                ->label('Fitur')
                ->schema([
                    TextInput::make('value')
                        ->label('Fitur')
                        ->required()
                        ->placeholder('Masukan Fitur'),
                ])
                ->default([])
                ->addActionLabel('Tambah Fitur')
                ->reorderable()
                ->columns(1),


            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('judul')
                ->label('Judul')
                ->searchable()
                ->sortable(),

            TextColumn::make('subjudul')
                ->label('Sub Judul')
                ->searchable()
                ->sortable(),

            TextColumn::make('show_vat')
                ->label('Show VAT')
                ->searchable()
                ->sortable(),

            TextColumn::make('label_tombol')
                ->label('Label Tombol')
                ->searchable()
                ->sortable(),

            TextColumn::make('warna_tombol')
                ->label('Warna Tombol')
                ->searchable()
                ->sortable(),


            TextColumn::make('harga')
                ->label('Harga'),



            TextColumn::make('fitur')
                ->label('Fitur')
                ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                ->limit(50)

            ])


            ->filters([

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
            'index' => Pages\ListPakets::route('/'),
            'create' => Pages\CreatePaket::route('/create'),
            'edit' => Pages\EditPaket::route('/{record}/edit'),
        ];
    }
}
