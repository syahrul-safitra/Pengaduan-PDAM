<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';

    public const KATEGORI = [
        'aliran'   => 'Gangguan Aliran Air',
        'bocor'    => 'Kebocoran Pipa',
        'tagihan'  => 'Masalah Tagihan',
        'kualitas' => 'Kualitas Air',
        'meteran'  => 'Meteran Air',
        'lainnya'  => 'Lainnya',
    ];

    public const STATUS = [
        'menunggu'     => 'Menunggu',
        'diverifikasi' => 'Diverifikasi',
        'diproses'     => 'Diproses',
        'selesai'      => 'Selesai',
        'ditolak'      => 'Ditolak',
    ];

    /** Disk penyimpanan foto bukti → folder public/uploads (lihat config/filesystems.php). */
    public const DISK_FOTO = 'uploads';

    /** Status yang dianggap masih berjalan (belum selesai/ditolak). */
    public const STATUS_AKTIF = ['menunggu', 'diverifikasi', 'diproses'];

    protected $fillable = [
        'kode',
        'user_id',
        'kategori',
        'judul',
        'deskripsi',
        'lokasi',
        'foto',
        'status',
    ];

    public function getRouteKeyName(): string
    {
        return 'kode';
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tanggapan(): HasMany
    {
        return $this->hasMany(Tanggapan::class)->oldest()->orderBy('id');
    }

    public function tanggapanTerakhir(): HasOne
    {
        return $this->hasOne(Tanggapan::class)->latestOfMany();
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    /** URL foto bukti, mis. http://localhost:8000/uploads/pengaduan/abc.jpg */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('uploads/'.$this->foto) : null;
    }

    /** Info file foto untuk ditampilkan (null jika file tidak ditemukan). */
    public function fotoInfo(): ?array
    {
        $disk = Storage::disk(self::DISK_FOTO);

        if (! $this->foto || ! $disk->exists($this->foto)) {
            return null;
        }

        $ukuran = @getimagesize($disk->path($this->foto));

        return [
            'url' => $this->foto_url,
            'nama' => 'foto-'.strtolower($this->kode).'.'.pathinfo($this->foto, PATHINFO_EXTENSION),
            'kb' => (int) ceil($disk->size($this->foto) / 1024),
            'dimensi' => $ukuran ? $ukuran[0].' × '.$ukuran[1].' px' : null,
        ];
    }

    /** Membuat kode unik harian: ADU-YYYYMMDD-NNN */
    public static function buatKode(): string
    {
        $prefix = 'ADU-'.now()->format('Ymd').'-';
        $terakhir = static::where('kode', 'like', $prefix.'%')->orderByDesc('kode')->value('kode');
        $urut = $terakhir ? ((int) substr($terakhir, -3)) + 1 : 1;

        return $prefix.str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Filter umum: pencarian, status, kategori, rentang tanggal, pelanggan.
     * Dipakai di halaman Data Pengaduan dan Laporan.
     */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] ?? null, function (Builder $q, $cari) {
                $q->where(function (Builder $w) use ($cari) {
                    $w->where('kode', 'like', "%{$cari}%")
                        ->orWhere('judul', 'like', "%{$cari}%")
                        ->orWhereHas('pelanggan', fn (Builder $p) => $p
                            ->where('name', 'like', "%{$cari}%")
                            ->orWhere('no_pelanggan', 'like', "%{$cari}%"));
                });
            })
            ->when($f['status'] ?? null, fn (Builder $q, $v) => $q->where('status', $v))
            ->when($f['kategori'] ?? null, fn (Builder $q, $v) => $q->where('kategori', $v))
            ->when($f['pelanggan'] ?? null, fn (Builder $q, $v) => $q->where('user_id', $v))
            ->when($f['dari'] ?? null, fn (Builder $q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($f['sampai'] ?? null, fn (Builder $q, $v) => $q->whereDate('created_at', '<=', $v));
    }
}
