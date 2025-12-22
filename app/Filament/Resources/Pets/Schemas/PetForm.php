<?php

namespace App\Filament\Resources\Pets\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Kita bagi form menjadi dua bagian utama
                Section::make('Informasi Dasar')
                    ->description('Masukkan detail informasi mengenai hewan peliharaan.')
                    ->schema([
                        Grid::make(2) // Membagi menjadi 2 kolom
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Hewan')
                                    ->required()
                                    ->placeholder('Contoh: Mochi'),

                                Select::make('species')
                                    ->label('Jenis Hewan')
                                    ->options([
                                        'Kucing' => 'Kucing',
                                        'Anjing' => 'Anjing',
                                        'Lainnya' => 'Lainnya',
                                    ])
                                    ->required(),

                                TextInput::make('breed')
                                    ->label('Ras / Keturunan')
                                    ->placeholder('Contoh: Persis atau Golden Retriever'),

                                TextInput::make('age')
                                    ->label('Umur (Tahun)')
                                    ->numeric()
                                    ->required(),
                            ]),

                        Textarea::make('description')
                            ->label('Deskripsi/Catatan')
                            ->placeholder('Jelaskan kondisi atau kepribadian hewan...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Media & Status')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Foto Hewan')
                            ->image() // Hanya menerima file gambar
                            ->directory('pets') // Disimpan di folder storage/app/public/pets
                            ->imageEditor() // Fitur crop/edit gambar bawaan Filament
                            ->columnSpanFull(),

                        Select::make('status')
                            ->label('Status Adopsi')
                            ->options([
                                'available' => 'Tersedia',
                                'adopted' => 'Sudah Diadopsi',
                            ])
                            ->default('available')
                            ->required(),
                    ]),
            ]);
    }
}