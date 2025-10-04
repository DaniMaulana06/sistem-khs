<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MahasiswaResource\Pages;
use App\Filament\Resources\MahasiswaResource\RelationManagers;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use function Laravel\Prompts\select;

class MahasiswaResource extends Resource
{
    protected static ?string $model = Mahasiswa::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nim')
                    ->label('NIM')
                    ->required()
                    ->maxLength(20),
                TextInput::make('nama')
                    ->label('Nama Mahasiswa')
                    ->required()
                    ->maxLength(50),
                Select::make('prodi')
                    ->label('Program Studi')
                    ->options([
                        'D4 Manajemen Informatika' => 'D4 Manajemen Informatika',
                        'D3 Manajemen Informatika' => 'D3 Manajemen Informatika',
                    ])
                    ->reactive() 
                    ->native(false)
                    ->rules('required'),
                Select::make('tahun_masuk')
                    ->label('Tahun Masuk')
                    ->options([
                        '2020' => '2020',
                        '2021' => '2021',
                        '2022' => '2022',
                        '2023' => '2023',
                    ])
                    ->native(false)
                    ->rules('required'),
                Select::make('kelas')
                    ->label('Kelas')
                    ->options(function (callable $get) {
                        $prodi = $get('prodi');
                        if ($prodi === 'D4 Manajemen Informatika') {
                            return [
                                'MIA' => 'MIA',
                                'MIB' => 'MIB',
                                'MIC' => 'MIC',
                                'MID' => 'MID',
                                'MIM' => 'MIM',
                                'MIN' => 'MIN',
                            ];
                        } elseif ($prodi === 'D3 Manajemen Informatika') {
                            return [
                                'IA' => 'IA',
                                'IB' => 'IB',
                                'IC' => 'IC',
                                'ID' => 'ID',
                                'IE' => 'IE',
                                'IF' => 'IF',
                                'IM' => 'IM',
                                'IN' => 'IN',
                            ];
                        }
                    })
                    ->native(false)
                    ->reactive()
                    ->afterStateUpdated(fn(callable $get) => ('prodi') === null)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),
                TextColumn::make('nim')
                    ->label('NIM')
                    ->searchable(),
                TextColumn::make('nama')
                    ->label('Nama Mahasiswa')
                    ->searchable(),
                TextColumn::make('prodi')
                    ->label('Program Studi')
                    ->searchable(),
                TextColumn::make('tahun_masuk')
                    ->label('Tahun Masuk')
                    ->searchable(),
                TextColumn::make('kelas')
                    ->label('Kelas')
                    ->searchable(),
            ])
            ->filters([
                // SelectFilter::make('prodi')
                // ->options([
                //     'D4 Manajemen Informatika'=> 'D4 Manajemen Informatika',
                //     'D3 Manajemen Informatika'=> 'D3 Manajemen Informatika',
                // ]),
                SelectFilter::make('kelas')
                ->options([
                    'MIA'=>'MIA',
                    'MIB'=>'MIB',
                ]),
                
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('cetakKHS')
                    ->label('Cetak KHS')
                    ->action(function ($record) {
                        try {
                            // Load relasi dengan lebih detail dan debugging
                            $mahasiswa = Mahasiswa::with([
                                'nilai' => function($query) {
                                    $query->with('mataKuliah');
                                }
                            ])->find($record->id);

                            // Debug: Cek apakah data ter-load
                            if (!$mahasiswa) {
                                throw new \Exception('Mahasiswa tidak ditemukan');
                            }

                            if ($mahasiswa->nilai->isEmpty()) {
                                throw new \Exception('Data nilai tidak ditemukan untuk mahasiswa ini');
                            }


                            // Load PDF dengan data yang sudah ter-load
                            $pdf = Pdf::loadView('pdf.khs', [
                                'mahasiswa' => $mahasiswa,
                                'nilai' => $mahasiswa->nilai,
                            ]);

                            // Set paper dan orientasi
                            $pdf->setPaper('A4', 'portrait');

                            // Stream download
                            return response()->streamDownload(
                                fn() => print($pdf->output()), 
                                'khs_' . str_replace(' ', '_', $mahasiswa->nama) . '.pdf'
                            );

                        } catch (\Exception $e) {
                            // Handle error dengan notifikasi
                            \Filament\Notifications\Notification::make()
                                ->title('Error saat generate PDF')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                            
                            return null;
                        }
                    })
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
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
            'index' => Pages\ListMahasiswas::route('/'),
            'create' => Pages\CreateMahasiswa::route('/create'),
            'edit' => Pages\EditMahasiswa::route('/{record}/edit'),
        ];
    }
}