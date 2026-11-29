<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Sertifikat')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Sertifikat / Penghargaan')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('issuer')
                            ->label('Lembaga Penerbit')
                            ->required()
                            ->placeholder('Kemdikbudristek / Dicoding / Universitas Tidar'),
                        Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'technical' => 'Technical (Pemrograman)',
                                'competition' => 'Competition & Program (P2MW / Lomba)',
                                'activity' => 'Activity (Kegiatan / Organisasi)',
                            ])
                            ->required(),
                        TextInput::make('issued_year')
                            ->label('Tahun Terbit')
                            ->required()
                            ->placeholder('2026'),
                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),
                        TextInput::make('credential_id')
                            ->label('Credential ID (Opsional)'),
                        TextInput::make('credential_url')
                            ->label('URL Verifikasi (Opsional)')
                            ->url(),
                        FileUpload::make('file_path')
                            ->label('Gambar Sertifikat')
                            ->disk('public')
                            ->directory('certificates')
                            ->image()
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->label('Publikasikan')
                            ->default(true),
                    ]),
            ]);
    }
}
