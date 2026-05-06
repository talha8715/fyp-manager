<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Milestone extends Model
{
    protected $fillable = ['semester_id', 'name', 'description', 'due_date', 'phase'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function teamMilestones(): HasMany
    {
        return $this->hasMany(TeamMilestone::class);
    }
}
