<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'judul_foto',
        'deskripsi_foto',
        'nama_file',
        'tanggal_upload',
        'user_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_upload' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function savedBy(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SavedPhoto::class);
    }

    public function isLikedBy($user): bool
    {
        if (!$user) return false;
        return $this->likes->contains('user_id', $user->id);
    }

    public function isSavedBy($user): bool
    {
        if (!$user) return false;
        return $this->savedBy->contains('user_id', $user->id);
    }
}
