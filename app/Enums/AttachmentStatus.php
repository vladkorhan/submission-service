<?php

namespace App\Enums;

enum AttachmentStatus: string
{
    case Pending = 'pending';
    case Scanned = 'scanned';
    case Rejected = 'rejected';

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Scanned => 'success',
            self::Rejected => 'danger',
        };
    }
}
