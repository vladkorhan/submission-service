<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case NeedsFix = 'needs_fix';
    case Accepted = 'accepted';
    case Rejected = 'rejected';

    /**
     * Returns valid jury transitions from the current status.
     *
     * @return list<self>
     */
    public function allowedJuryTransitions(): array
    {
        return match ($this) {
            self::Submitted => [self::NeedsFix, self::Accepted, self::Rejected],
            default => [],
        };
    }

    public function isEditableByParticipant(): bool
    {
        return in_array($this, [self::Draft, self::NeedsFix], strict: true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::NeedsFix => 'Needs Fix',
            self::Accepted => 'Accepted',
            self::Rejected => 'Rejected',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'secondary',
            self::Submitted => 'primary',
            self::NeedsFix => 'warning',
            self::Accepted => 'success',
            self::Rejected => 'danger',
        };
    }
}
