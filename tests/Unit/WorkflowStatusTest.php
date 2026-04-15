<?php

namespace Tests\Unit;

use App\Enums\WorkflowStatus;
use PHPUnit\Framework\TestCase;

class WorkflowStatusTest extends TestCase
{
    public function test_all_statuses_have_labels(): void
    {
        foreach (WorkflowStatus::cases() as $status) {
            $this->assertNotEmpty($status->label(), "Statut {$status->value} n'a pas de label.");
        }
    }

    public function test_all_statuses_have_colors(): void
    {
        foreach (WorkflowStatus::cases() as $status) {
            $this->assertNotEmpty($status->color(), "Statut {$status->value} n'a pas de couleur.");
        }
    }

    public function test_draft_can_transition_to_submitted(): void
    {
        $draft = WorkflowStatus::Draft;
        $this->assertContains(WorkflowStatus::Submitted, $draft->allowedTransitions());
    }

    public function test_draft_cannot_transition_to_published(): void
    {
        $draft = WorkflowStatus::Draft;
        $this->assertNotContains(WorkflowStatus::Published, $draft->allowedTransitions());
    }

    public function test_submitted_can_transition_to_under_review(): void
    {
        $submitted = WorkflowStatus::Submitted;
        $this->assertContains(WorkflowStatus::UnderReview, $submitted->allowedTransitions());
    }

    public function test_submitted_can_be_rejected(): void
    {
        $submitted = WorkflowStatus::Submitted;
        $this->assertContains(WorkflowStatus::Rejected, $submitted->allowedTransitions());
    }

    public function test_under_review_can_transition_to_validated(): void
    {
        $underReview = WorkflowStatus::UnderReview;
        $this->assertContains(WorkflowStatus::Validated, $underReview->allowedTransitions());
    }

    public function test_validated_can_be_published(): void
    {
        $validated = WorkflowStatus::Validated;
        $this->assertContains(WorkflowStatus::Published, $validated->allowedTransitions());
    }

    public function test_published_can_be_archived(): void
    {
        $published = WorkflowStatus::Published;
        $this->assertContains(WorkflowStatus::Archived, $published->allowedTransitions());
    }

    public function test_rejected_can_go_back_to_draft(): void
    {
        $rejected = WorkflowStatus::Rejected;
        $this->assertContains(WorkflowStatus::Draft, $rejected->allowedTransitions());
    }

    public function test_can_transition_to_returns_true_for_valid_transition(): void
    {
        $this->assertTrue(WorkflowStatus::Draft->canTransitionTo(WorkflowStatus::Submitted));
    }

    public function test_can_transition_to_returns_false_for_invalid_transition(): void
    {
        $this->assertFalse(WorkflowStatus::Draft->canTransitionTo(WorkflowStatus::Published));
    }

    public function test_from_value_returns_correct_enum(): void
    {
        $status = WorkflowStatus::from('draft');
        $this->assertEquals(WorkflowStatus::Draft, $status);
    }

    public function test_workflow_covers_all_seven_statuses(): void
    {
        $this->assertCount(7, WorkflowStatus::cases());
    }
}
