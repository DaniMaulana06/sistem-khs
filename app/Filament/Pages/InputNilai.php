<?php

namespace App\Filament\Pages;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use Closure;
use Filament\Pages\Page;
use Filament\Contracts\HasForms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms as ContractsHasForms;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use function Laravel\Prompts\select;

class InputNilai extends Page implements ContractsHasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.pages.input-nilai';
    // protected static string $view = 'filament.resources.mahasiswa    -resource.pages.input-nilai';
    public ?string $tahunMasuk = null;
    public ?string $kelas = null;
    public ?int $mata_kuliah_id = null;
    public ?string $kode_mk = null;
    // public string|int|null $kode_mk = null; //konversi dari string ke int

    public ?array $nilaiMahasiswa = [];
    public ?string $namaDosen;

    public function mount(): void
    {
        // dd(auth()->user()->dosen);
        $user = auth()->user();
        if (!$user || !$user->dosen) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
        if (auth()->user()->role !== 'dosen') {
            abort(403, 'Hanya dosen yang bisa mengakses halaman ini.');
        }

        $this->namaDosen = auth()->user()->dosen->nama ?? null;
        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            Grid::make()
                ->schema([
                    Select::make('tahunMasuk')
                        ->label('Tahun Masuk')
                        ->options(Mahasiswa::query()->select('tahun_masuk')->distinct()->pluck('tahun_masuk', 'tahun_masuk'))
                        ->reactive()
                        ->native(false)
                        ->afterStateUpdated(fn() => $this->reset('kelas', 'nilaiMahasiswa')),

                    Select::make('kelas')
                        ->label('Kelas')
                        ->options(function (callable $get) {
                            return Mahasiswa::query()
                                ->where('tahun_masuk', $get('tahunMasuk'))
                                ->select('kelas')->distinct()->pluck('kelas', 'kelas');
                        })
                        ->reactive()
                        ->native(false)
                        ->afterStateUpdated(fn() => $this->loadMahasiswa()),

                    Select::make('kode_mk')
                        ->label('Mata Kuliah')
                        ->options(MataKuliah::all()->pluck('nama', 'kode_mk'))
                        ->native(false)
                        ->required(),
                ]),

            Section::make('Daftar Mahasiswa')
                ->schema([
                    Repeater::make('nilaiMahasiswa')
                        ->label('Input Nilai')
                        ->schema([
                            TextInput::make('nama')
                                ->disabled(),
                            TextInput::make('nilai_angka')->label('Nilai Angka')
                                ->afterStateUpdated(function (Set $set, $state) {
                                    $set('nilai_huruf', match (true) {
                                        $state >= 85 => 'A',
                                        $state >= 70 => 'B',
                                        $state >= 60 => 'C',
                                        $state >= 50 => 'D',
                                        default => 'E',
                                    });
                                })
                                ->reactive()
                                ->numeric()
                                ->required(),

                            TextInput::make('nilai_huruf')->label('Nilai Huruf')->required()->disabled(),
                        ])
                        ->columns(3)
                        ->default(fn() => $this->nilaiMahasiswa),
                ]),
        ];
    }

    public function loadMahasiswa(): void
    {
        $mahasiswa = Mahasiswa::where('tahun_masuk', $this->tahunMasuk)
            ->where('kelas', $this->kelas)
            ->get();

        $this->nilaiMahasiswa = $mahasiswa->map(function ($mhs) {
            return [
                'id' => $mhs->id,
                'nama' => $mhs->nama,
                'nilai_angka' => null,
                'nilai_huruf' => null,
            ];
        })->toArray();
    }

    public function submit(): void
    {
        $dosenId = auth()->user()->dosen->id ?? null;

        foreach ($this->nilaiMahasiswa as $item) {
            Nilai::updateOrCreate(
                [
                    'mahasiswa_id' => $item['id'],
                    'kode_mk' => $this->form->getState()['kode_mk'],
                    // 'dosen_id' => auth()->id(),
                    'dosen_id' => $dosenId,
                ],
                [
                    'nilai_angka' => $item['nilai_angka'],
                    'nilai_huruf' => $item['nilai_huruf'],
                    'tahun_ajaran_id' => now()->year, // sesuaikan
                ]
            );
        }

        Notification::make()
            ->title('Nilai berhasil disimpan!')
            ->success()
            ->send();
        $this->reset(['tahunMasuk', 'kelas', 'kode_mk', 'nilaiMahasiswa']);
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user && $user->role === 'dosen';
    }

     public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();
        return $user && $user->role === 'dosen';
    }
}
