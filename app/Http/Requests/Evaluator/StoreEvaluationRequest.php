<?php

namespace App\Http\Requests\Evaluator;

use App\Enums\Decision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('rejection_reason') && is_string($this->input('rejection_reason'))) {
            $this->merge([
                'rejection_reason' => trim($this->input('rejection_reason')),
            ]);
        }

        if ($this->has('remarks') && is_string($this->input('remarks'))) {
            $this->merge([
                'remarks' => trim($this->input('remarks')),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'decision' => ['required', Rule::enum(Decision::class)],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'rejection_reason' => [
                'nullable',
                'string',
                'max:2000',
                'required_if:decision,'.Decision::Rejected->value,
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'score.required' => 'Enter a score from 0 to 100.',
            'score.integer' => 'Score must be a whole number.',
            'score.min' => 'Score must be at least 0.',
            'score.max' => 'Score must not exceed 100.',
            'decision.required' => 'Select a decision (Approve or Reject).',
            'rejection_reason.required_if' => 'A rejection reason is required when rejecting an application.',
        ];
    }
}
