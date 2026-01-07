<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'wilayah',
        'jenis_pekerjaan',
        'teknisi_id',
        'admin_id',
        'status',
        'prioritas',
        'tanggal_pengerjaan',
        'deskripsi',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pengerjaan' => 'date',
        ];
    }

    /**
     * Get the teknisi assigned to this project.
     */
    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    /**
     * Get the admin (pengawas) assigned to this project.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Get the logs for this project.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(ProjectLog::class, 'project_id');
    }

    /**
     * Get the chats for this project.
     */
    public function chats(): HasMany
    {
        return $this->hasMany(ProjectChat::class, 'project_id');
    }

    /**
     * Check if the given user is the owner (admin) of this project.
     */
    public function isOwnedBy($userId): bool
    {
        return $this->admin_id === $userId;
    }

    /**
     * Check if the given user can access chat for this project.
     * Only the assigned teknisi and admin can chat.
     */
    public function canChat($userId): bool
    {
        return $this->admin_id === $userId || $this->teknisi_id === $userId;
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to filter by prioritas.
     */
    public function scopeByPrioritas($query, $prioritas)
    {
        return $query->where('prioritas', $prioritas);
    }

    /**
     * Scope a query to filter by teknisi.
     */
    public function scopeByTeknisi($query, $teknisiId)
    {
        return $query->where('teknisi_id', $teknisiId);
    }
}

