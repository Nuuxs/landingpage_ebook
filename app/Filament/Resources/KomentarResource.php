<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KomentarResource\Pages;
use App\Filament\Resources\KomentarResource\RelationManagers;
use App\Models\komentar;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\ViewField;
use Phpsa\FilamentRatingStar\Forms\Components\RatingStar;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Columns\ImageColumn;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;



class KomentarResource extends Resource
{
    protected static ?string $model = komentar::class;

    protected static ?string $navigationGroup = 'Tampilan Atas';


    public static function getnavigationSort(): int
    {
        return 3;
    }

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationLabel = 'Komentar Orang-orang';

    public static ?string $label = 'Komentar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama')
                ->required()
                ->placeholder('Masukan Nama'),

                TextInput::make('pekerjaan')
                ->required()
                ->placeholder('Masukan Pekerjaan'),

                TextInput::make('komentar')
                ->required()
                ->placeholder('Masukan Komentar'),


                Select::make('rating')
                ->placeholder('beri kami Rating')
                ->required()
                ->options([
                        1 => '⭐',
                        2 => '⭐⭐',
                        3 => '⭐⭐⭐',
                        4 => '⭐⭐⭐⭐',
                        5 => '⭐⭐⭐⭐⭐',
                ]),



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
                TextColumn::make('komentar'),
                TextColumn::make('rating')
                 ->formatStateUsing(fn ($state) => str_repeat('⭐', $state)),

                ImageColumn::make('gambar')
                    ->disk('uploadnew')
                    ->height(100),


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
            'index' => Pages\ListKomentars::route('/'),
            'create' => Pages\CreateKomentar::route('/create'),
            'edit' => Pages\EditKomentar::route('/{record}/edit'),
        ];
    }
}
