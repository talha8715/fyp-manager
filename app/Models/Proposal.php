<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proposal extends Model
{
    protected $fillable = [
        'team_id', 'title', 'abstract', 'domain_id',
        'tools_technologies', 'status', 'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(ProjectDomain::class, 'domain_id');
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(ProposalFeedback::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
