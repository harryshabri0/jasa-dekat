<?php

namespace App\Enums;

enum ComplaintStatus: string
{
    case Open = 'open';
    case InReview = 'in_review';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Baru',
            self::InReview => 'Ditinjau',
            self::Resolved => 'Selesai',
            self::Rejected => 'Ditolak',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Open => 'bg-amber-50 text-amber-700 ring-amber-200',
            self::InReview => 'bg-sky-50 text-sky-700 ring-sky-200',
            self::Resolved => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            self::Rejected => 'bg-rose-50 text-rose-700 ring-rose-200',
        };
    }
}
