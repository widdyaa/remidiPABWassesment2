<?php

namespace Modules\Laporan\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Modules\Sensor\Models\Sensor;

class Laporan extends Model
{
    protected $table = 'laporans';

    protected $fillable = [
        'user_id',
        'sensor_id',
        'deskripsi_laporan',
        'file_bukti',
        'nama_file',
    ];

    // supaya field file_url ikut muncul di JSON
    protected $appends = ['file_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }

    public function getFileUrlAttribute()
    {
        if ($this->file_bukti) {
            return Storage::url($this->file_bukti);
        }

        return null;
    }
}