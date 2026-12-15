<?php

declare(strict_types=1);

namespace App\Enums;

enum LegalStatus: string
{
    case Active = 'active';
    case InProgress = 'in_progress';
    case Planned = 'planned';

    public function label(?string $locale = null): string
    {
        $label = __('common.legal_status.'.$this->value, [], $locale);

        return is_string($label)
            ? $label
            : ucfirst(str_replace('_', ' ', $this->value));
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Active => 'inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-600/20',
            self::InProgress => 'inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-600/20',
            self::Planned => 'inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-500/20',
        };
    }
}
