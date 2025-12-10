<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeminarReviewModel extends Model
{
    use HasFactory;

    // Nama tabel sesuai dengan database (dan file TS sebelumnya: t_seminar_review)
    protected $table = 't_seminar_review';

    // Primary Key bertipe String (UUID)
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'seminar_id',
        'reviewer_id',
        'status',          // 'menunggu', 'revisi', 'disetujui'
        'catatan',         // Catatan review dari dosen
        'tanggal_review',
        'file_revisi'      // Opsional: jika reviewer upload file balik (Form 1)
    ];

    /**
     * Relasi ke Seminar (Parent)
     */
    public function seminar()
    {
        return $this->belongsTo(SeminarModel::class, 'seminar_id', 'id');
    }

    /**
     * Relasi ke Profil Dosen (Reviewer)
     */
    public function reviewer()
    {
        return $this->belongsTo(ProfilDosenModel::class, 'reviewer_id', 'id');
    }
}