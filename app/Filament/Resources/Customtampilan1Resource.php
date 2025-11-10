<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Customtampilan1Resource\Pages;
use App\Filament\Resources\Customtampilan1Resource\RelationManagers;
use App\Models\custom1;
use Filament\Forms;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class Customtampilan1Resource extends Resource
{
    protected static ?string $model = custom1::class;
        protected static ?string $navigationGroup = 'Tampilan Atas';

            public static function getnavigationSort(): int
    {
        return 1;
    }


    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
        protected static ?string $navigationLabel = 'Judulcustom1';
            public static ?string $label = 'Judulcustom1';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('judul_awal')
                ->required()
                ->placeholder('Masukan Judul Atas'),

                TextInput::make('judul_highlight')
                ->required()
                ->placeholder('Masukan Judul Highlight'),

                TextInput::make('judulsetelahanimasi')
                ->placeholder('Masukan Judul setelah animasi kata'),

                TextInput::make('judul_akhir')
                ->placeholder('Masukan Judul akhir'),

                ColorPicker::make('highlight_warna')
                ->required()
                ->placeholder('Masukan Warna Highlight'),

                TextInput::make('katasetelahjudul')
                ->required()
                ->placeholder('Masukan Judul Highlight'),

                TextInput::make('animasikata1')
                ->placeholder('Masukan Animasi Kata1'),

                TextInput::make('animasikata2')
                ->placeholder('Masukan Animasi Kata2'),

                TextInput::make('animasikata3')
                ->placeholder('Masukan Animasi Kata3'),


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

                TextColumn::make('judul_awal')->label('Judul Atas'),

                TextColumn::make('judul_highlight')->label('Judul Highlight'),

                TextColumn::make('judulsetelahanimasi')->label('Judul Setelah Animasi'),

                TextColumn::make('judul_akhir')->label('Judul Akhir'),

                TextColumn::make('highlight_warna')->label('Warna Highlight'),

                TextColumn::make('katasetelahjudul')->label('Kata Setelah Judul'),

                TextColumn::make('animasikata1')->label('Animasi Kata1'),

                TextColumn::make('animasikata2')->label('Animasi Kata2'),

                TextColumn::make('animasikata3')->label('Animasi Kata3'),


                ImageColumn::make('gambar')
                ->disk('uploadnew')
                ->height(200),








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
            'index' => Pages\ListCustomtampilan1s::route('/'),
            // 'create' => Pages\CreateCustomtampilan1::route('/create'),
            'edit' => Pages\EditCustomtampilan1::route('/{record}/edit'),
        ];
    }
}
