<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
   public const STATUS_PENDING_IDEA_REVIEW =
    'pending_idea_review';

public const STATUS_IDEA_REVISION_REQUIRED =
    'idea_revision_required';

public const STATUS_READY_FOR_SUPERVISION =
    'ready_for_supervision';

public const STATUS_PENDING_SUPERVISION =
    'pending_supervision';

public const STATUS_PENDING_IDEA_APPROVAL =
    'pending_idea_approval';

public const STATUS_IDEA_APPROVED =
    'idea_approved';

public const STATUS_IDEA_REJECTED =
    'idea_rejected';

    protected $fillable = [
        'title',
        'description',
        'status',
        'team_id',
        'supervisor_id',
        'coordinator_id',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Supervisor::class);
    }

    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(Coordinator::class);
    }
    public function supervisionRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
    return $this->hasMany(SupervisionRequest::class);
    }
    // مراحل المشروع

public function stages(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Stage::class);
}
}