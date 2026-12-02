<?php

namespace App\Models;

use Database\Factories\TamuFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('tamu')]
#[Fillable([
    'nama',
    'email',
    'telepon',
    'instansi',
    'keperluan',
    'bertemu_dengan',
    'tanggal_kunjungan',
    'catatan',
    'check_out_at',
])]
class Tamu extends Model
{
    /** @use HasFactory<TamuFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'check_out_at' => 'datetime',
        ];
    }

    /**
     * Determine whether the guest is still visiting.
     */
    public function getStatusAttribute(): string
    {
        return $this->check_out_at === null ? 'di_tempat' : 'pulang';
    }

    /**
     * Get a human readable label for the guest status.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'di_tempat' ? 'Masih di Tempat' : 'Sudah Pulang';
    }

    /**
     * Get the visit duration in a human readable format.
     */
    public function getDurasiAttribute(): ?string
    {
        if ($this->check_out_at === null) {
            return null;
        }

        return $this->created_at->diffForHumans($this->check_out_at, true);
    }

    /**
     * Apply search and filter conditions to the query.
     *
     * @param  array{q?: string|null, dari?: string|null, sampai?: string|null, status?: string|null}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $kataKunci = '%'.$filters['q'].'%';

                $query->where(function (Builder $query) use ($kataKunci): void {
                    $query->where('nama', 'like', $kataKunci)
                        ->orWhere('email', 'like', $kataKunci)
                        ->orWhere('telepon', 'like', $kataKunci)
                        ->orWhere('instansi', 'like', $kataKunci)
                        ->orWhere('bertemu_dengan', 'like', $kataKunci)
                        ->orWhere('keperluan', 'like', $kataKunci);
                });
            })
            ->when(filled($filters['dari'] ?? null), fn (Builder $query) => $query->whereDate('tanggal_kunjungan', '>=', $filters['dari']))
            ->when(filled($filters['sampai'] ?? null), fn (Builder $query) => $query->whereDate('tanggal_kunjungan', '<=', $filters['sampai']))
            ->when(filled($filters['status'] ?? null), function (Builder $query) use ($filters): void {
                if ($filters['status'] === 'pulang') {
                    $query->whereNotNull('check_out_at');

                    return;
                }

                $query->whereNull('check_out_at');
            });
    }
}
