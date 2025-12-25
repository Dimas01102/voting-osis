<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class VotingSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_active',
        'start_at',
        'end_at',
        'announcement_date',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'announcement_date' => 'datetime',
        ];
    }

    public static function current()
    {
        $setting = self::first() ?? self::create([
            'is_active' => false,
        ]);

        // AUTO CLOSE: Jika sudah lewat tanggal pengumuman, tutup otomatis
        if ($setting->announcement_date && Carbon::now()->gte($setting->announcement_date)) {
            if ($setting->is_active) {
                $setting->is_active = false;
                $setting->end_at = $setting->announcement_date;
                $setting->save();
            }
        }

        return $setting;
    }

    public function isVotingActive(): bool
    {
        // Jika sudah lewat tanggal pengumuman, voting otomatis tutup
        if ($this->announcement_date && Carbon::now()->gte($this->announcement_date)) {
            return false;
        }

        return $this->is_active;
    }

    /**
     * Cek apakah hasil sudah bisa dilihat
     */
    public function canViewResults(): bool
    {
        if (!$this->announcement_date) {
            return !$this->is_active;
        }

        $announcementDate = $this->announcement_date instanceof Carbon 
            ? $this->announcement_date 
            : Carbon::parse($this->announcement_date);

        return Carbon::now()->gte($announcementDate);
    }

    /**
     * Format tanggal pengumuman
     */
    public function getFormattedAnnouncementDate(): string
    {
        if (!$this->announcement_date) {
            return 'Belum ditentukan';
        }

        $date = $this->announcement_date instanceof Carbon 
            ? $this->announcement_date 
            : Carbon::parse($this->announcement_date);

        return $date->locale('id')->isoFormat('dddd, D MMMM YYYY [pukul] HH:mm');
    }

    /**
     * Cek apakah voting sudah final (tidak bisa dibuka lagi)
     */
    public function isVotingFinalized(): bool
    {
        // Voting final jika:
        // 1. Ada tanggal pengumuman DAN
        // 2. Sudah lewat tanggal pengumuman DAN
        // 3. Ada data vote
        return $this->announcement_date 
            && Carbon::now()->gte($this->announcement_date)
            && \App\Models\Vote::count() > 0;
    }

    /**
     * Cek berapa lama lagi sampai pengumuman
     */
    public function getTimeUntilAnnouncement(): string
    {
        if (!$this->announcement_date) {
            return '';
        }

        $now = Carbon::now();
        $announcement = $this->announcement_date instanceof Carbon 
            ? $this->announcement_date 
            : Carbon::parse($this->announcement_date);

        if ($now->gte($announcement)) {
            return 'Hasil sudah diumumkan';
        }

        $diff = $now->diff($announcement);

        if ($diff->days > 0) {
            return $diff->days . ' hari lagi';
        } elseif ($diff->h > 0) {
            return $diff->h . ' jam ' . $diff->i . ' menit lagi';
        } else {
            return $diff->i . ' menit lagi';
        }
    }
}