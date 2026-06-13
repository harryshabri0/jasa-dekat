<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Accepted => 'Diterima',
            self::Rejected => 'Ditolak',
            self::InProgress => 'Dikerjakan',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-50 text-amber-700 ring-amber-200',
            self::Accepted => 'bg-sky-50 text-sky-700 ring-sky-200',
            self::Rejected => 'bg-rose-50 text-rose-700 ring-rose-200',
            self::InProgress => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            self::Completed => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            self::Cancelled => 'bg-slate-100 text-slate-700 ring-slate-200',
        };
    }

    public function canMoveTo(self $target): bool
    {
        return match ($this) {
            self::Pending => in_array($target, [self::Accepted, self::Rejected, self::Cancelled], true),
            self::Accepted => $target === self::InProgress,
            self::InProgress => $target === self::Completed,
            default => false,
        };
    }
}

