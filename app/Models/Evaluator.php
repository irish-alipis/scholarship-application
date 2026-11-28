<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluator extends Model
{
    protected $fillable = ['user_id', 'employee_no'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedApplications(): HasMany
    {
        return $this->hasMany(Application::class, 'assigned_evaluator_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    /** Count of applications assigned to this evaluator still awaiting a decision. */
    public function pendingCount(): int
    {
        return $this->assignedApplications()
            ->where('status', ApplicationStatus::UnderEvaluation->value)
            ->count();
    }
}
