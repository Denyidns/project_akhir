<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TugasResource\Pages;
use App\Models\tugas;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Table;

class TugasResource extends Resource
{
    protected static ?string $model = tugas::class;

    protected static ?string $navigationLabel = 'Tugas';

    protected static ?string $modelLabel = 'Tugas';

    protected static ?string $pluralModelLabel = 'Tugas';

    protected static string | \UnitEnum | null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 4;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')->label('Judul Tugas')->required(),
            Textarea::make('deskripsi')->label('Deskripsi'),
            Select::make('mata_kuliah_id')->relationship('mataKuliah','nama')->label('Mata Kuliah'),
            DatePicker::make('due_date')->label('Tenggat Waktu'),
            Select::make('user_id')
                ->relationship('user', 'name')
                ->label('Mahasiswa')
                ->default(fn () => auth()->id())
                ->disabled(fn () => !auth()->user()?->hasRole('admin'))
                ->dehydrated()
                ->required(),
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
            TextColumn::make('judul')->label('Judul Tugas')->searchable(),
            TextColumn::make('mataKuliah.nama')->label('Mata Kuliah'),
            TextColumn::make('due_date')->label('Tenggat Waktu')->date(),
        ])->actions([
            EditAction::make(),
        ])->bulkActions([
            DeleteBulkAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTugass::route('/'),
            'create' => Pages\CreateTugas::route('/create'),
            'edit' => Pages\EditTugas::route('/{record}/edit'),
        ];
    }
}
