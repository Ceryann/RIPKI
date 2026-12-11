<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'title', 'company', 'category', 'location', 'island', 'province', 'city', 'address', 'latitude', 'longitude', 'salary', 'badge', 'job_type', 'perk', 'image_url', 'description'])]
class JobPost extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * Employer (user) yang membuat lowongan ini.
     */
    public function employer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Lamaran yang masuk ke lowongan ini.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
