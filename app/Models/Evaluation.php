<?php

namespace App\Models;

use App\Enums\Decision;
use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

class Evaluation extends Model
{
    // score, decision, rejection_reason and is_finalized change only through setScore() / finalize().
    protected $fillable = ['application_id', 'evaluator_id', 'remarks'];

    protected $attributes = ['is_finalized' => false];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'decision' => Decision::class,
            'is_finalized' => 'boolean',
            'evaluated_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(Evaluator::class);
    }

    /** Set the 0-100 evaluation score while the evaluation is still mutable. */
    public function setScore(int $score): void
    {
        $this->assertNotFinalized();

        if ($score < 0 || $score > 100) {
            throw new InvalidArgumentException('Score must be between 0 and 100.');
        }

        $this->score = $score;
    }

    /** Set the evaluation decision while the evaluation is still mutable. */
    public function setDecision(Decision $decision): void
    {
        $this->assertNotFinalized();
        $this->decision = $decision;
    }

    /** Set optional evaluator remarks while the evaluation is still mutable. */
    public function setRemarks(?string $remarks): void
    {
        $this->assertNotFinalized();
        $this->remarks = $remarks;
    }

    /** Set the rejection reason while the evaluation is still mutable. */
    public function setRejectionReason(?string $rejectionReason): void
    {
        $this->assertNotFinalized();
        $this->rejection_reason = $rejectionReason;
    }

    /** Lock the evaluation permanently and stamp the evaluation timestamp. */
    public function finalize(): void
    {
        $this->assertNotFinalized();
        $this->is_finalized = true;
        $this->evaluated_at = $this->evaluated_at ?? now();
        $this->save();
    }

    public function isFinalized(): bool
    {
        return (bool) $this->is_finalized;
    }

    private function assertNotFinalized(): void
    {
        if ($this->isFinalized()) {
            throw new DomainException('This evaluation has already been finalized.');
        }
    }
}
