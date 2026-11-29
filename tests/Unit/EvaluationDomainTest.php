<?php

namespace Tests\Unit;

use App\Enums\ApplicationStatus;
use App\Enums\Decision;
use App\Models\Application;
use App\Models\Evaluation;
use App\Models\Evaluator;
use App\Models\User;
use App\Reports\EvaluationReport;
use App\Reports\ReportGeneratorInterface;
use DomainException;
use InvalidArgumentException;
use Tests\TestCase;

class EvaluationDomainTest extends TestCase
{
    public function test_evaluation_score_must_be_between_zero_and_one_hundred(): void
    {
        $evaluation = new Evaluation;

        $evaluation->setScore(0);
        $this->assertSame(0, $evaluation->score);

        $evaluation->setScore(100);
        $this->assertSame(100, $evaluation->score);

        foreach ([-1, 101] as $invalid) {
            try {
                $evaluation->setScore($invalid);
                $this->fail("Expected score {$invalid} to be rejected.");
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_finalized_evaluation_cannot_be_modified(): void
    {
        $evaluation = new Evaluation;
        $evaluation->forceFill(['is_finalized' => true, 'score' => 88, 'decision' => Decision::Approved]);

        $this->assertTrue($evaluation->isFinalized());

        foreach ([
            fn () => $evaluation->setScore(95),
            fn () => $evaluation->setDecision(Decision::Rejected),
            fn () => $evaluation->setRemarks('Changed'),
            fn () => $evaluation->setRejectionReason('Changed'),
        ] as $mutation) {
            try {
                $mutation();
                $this->fail('Expected finalized evaluation to reject modification.');
            } catch (DomainException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_application_approve_and_reject_require_under_evaluation_status(): void
    {
        $application = new Application;

        foreach ([
            ApplicationStatus::Draft,
            ApplicationStatus::Submitted,
            ApplicationStatus::Approved,
            ApplicationStatus::Rejected,
            ApplicationStatus::Cancelled,
        ] as $status) {
            $application->forceFill(['status' => $status]);

            try {
                $application->approve(90, 'Good');
                $this->fail("Expected approve() from {$status->value} to fail.");
            } catch (DomainException) {
                $this->addToAssertionCount(1);
            }

            try {
                $application->reject(40, 'Incomplete');
                $this->fail("Expected reject() from {$status->value} to fail.");
            } catch (DomainException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_start_evaluation_rejects_non_submitted_applications_and_missing_profile(): void
    {
        $application = new Application;
        $evaluator = new Evaluator;
        $evaluator->id = 7;

        $application->forceFill(['status' => ApplicationStatus::Draft]);
        $this->expectException(DomainException::class);
        $application->startEvaluation($evaluator);
    }

    public function test_start_evaluation_requires_an_evaluator_profile_when_given_a_user(): void
    {
        $application = new Application;
        $application->forceFill(['status' => ApplicationStatus::Submitted]);

        $userWithoutProfile = new User;

        $this->expectException(DomainException::class);
        $application->startEvaluation($userWithoutProfile);
    }

    public function test_evaluation_report_implements_interface_and_exposes_title(): void
    {
        $report = new EvaluationReport;

        $this->assertInstanceOf(ReportGeneratorInterface::class, $report);
        $this->assertSame('Evaluation Report', $report->getTitle());
    }
}
