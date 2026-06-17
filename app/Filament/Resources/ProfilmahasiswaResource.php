<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfilmahasiswaResource\Pages;
use App\Models\Profilmahasiswa;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Table;

class ProfilmahasiswaResource extends Resource
{
    protected static ?string $model = Profilmahasiswa::class;

    protected static ?string $navigationLabel = 'Profil Mahasiswa';

    protected static ?string $modelLabel = 'Profil Mahasiswa';

    protected static ?string $pluralModelLabel = 'Profil Mahasiswa';

    protected static string | \UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?int $navigationSort = 1;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')
                ->relationship('user','name')
                ->label('Nama Pengguna')
                ->default(fn () => auth()->id())
                ->disabled(fn () => !auth()->user()?->hasRole('admin'))
                ->dehydrated()
                ->required(),
            TextInput::make('nim')->label('NIM')->required(),
            TextInput::make('jurusan')->label('Jurusan'),
            TextInput::make('angkatan')->label('Angkatan')->numeric(),
            Textarea::make('alamat')->label('Alamat'),
            FileUpload::make('foto')
                ->label('Foto')
                ->image()
                ->directory('profil-mahasiswa')
                ->nullable(),
            Select::make('mataKuliahs')
                ->relationship('mataKuliahs', 'nama')
                ->label('Mata Kuliah')
                ->multiple()
                ->preload(),
        ]);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user() && !auth()->user()->hasRole('admin')) {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->label('ID')->sortable(),
            ImageColumn::make('foto')->label('Foto')->circular(),
            TextColumn::make('user.name')->label('Nama'),
            TextColumn::make('nim')->label('NIM')->searchable(),
        ])->actions([
            EditAction::make(),
        ])->bulkActions([
            DeleteBulkAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfilmahasiswas::route('/'),
            'create' => Pages\CreateProfilmahasiswa::route('/create'),
            'edit' => Pages\EditProfilmahasiswa::route('/{record}/edit'),
        ];
    }
}
