<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JadwalKuliahResource\Pages;
use App\Models\JadwalKuliah;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Table;

class JadwalKuliahResource extends Resource
{
    protected static ?string $model = JadwalKuliah::class;

    protected static ?string $navigationLabel = 'Jadwal Kuliah';

    protected static ?string $modelLabel = 'Jadwal Kuliah';

    protected static ?string $pluralModelLabel = 'Jadwal Kuliah';

    protected static string | \UnitEnum | null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 3;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar-days';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('mata_kuliah_id')->relationship('mataKuliah','nama')->label('Mata Kuliah')->required(),
            TextInput::make('hari')->label('Hari')->required(),
            TextInput::make('jam_mulai')->label('Jam Mulai')->required(),
            TextInput::make('jam_selesai')->label('Jam Selesai')->required(),
            TextInput::make('ruangan')->label('Ruangan'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->label('ID')->sortable(),
            TextColumn::make('mataKuliah.nama')->label('Mata Kuliah'),
            TextColumn::make('hari')->label('Hari'),
            TextColumn::make('jam_mulai')->label('Jam Mulai'),
            TextColumn::make('jam_selesai')->label('Jam Selesai'),
        ])->actions([
            EditAction::make(),
        ])->bulkActions([
            DeleteBulkAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJadwalKuliahs::route('/'),
            'create' => Pages\CreateJadwalKuliah::route('/create'),
            'edit' => Pages\EditJadwalKuliah::route('/{record}/edit'),
        ];
    }
}
