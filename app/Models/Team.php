<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Team extends Model
{
    protected $fillable = ['name', 'semester_id', 'supervisor_id', 'status'];

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(TeamMember::class);
    }

    public function acceptedMembers(): HasMany
    {
        return $this->hasMany(TeamMember::class)->where('status', 'accepted');
    }

    public function proposal(): HasOne
    {
        return $this->hasOne(Proposal::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(TeamMilestone::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function presentations(): HasMany
    {
        return $this->hasMany(Presentation::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }
}
