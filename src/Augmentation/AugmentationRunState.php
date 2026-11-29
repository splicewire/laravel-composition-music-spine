<?php

namespace Splicewire\Composition\Music\Augmentation;

use Schemastud\DataSchemas\Attributes\Title;
use Schemastud\DataSchemas\Contracts\ProvidesEnumLabel;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * The state the augmentation Read op answers for one exact run (music-capability-lift ticket 06 Q4, on ticket 03
 * Q5): `none` (never asked), `pending` (the Task took the queue lock), `completed` (the take is stored and
 * metered), `failed` (the job failed, or a pending citation's queue lock is gone). `failed` is terminal per
 * attempt; a new `POST` is the retry.
 */
#[TypeScript, Title('Augmentation run state')]
enum AugmentationRunState: string implements ProvidesEnumLabel
{
    case None = 'none';
    case Pending = 'pending';
    case Completed = 'completed';
    case Failed = 'failed';

    /** The case's rendered label (launch 291, APP-09b): what a host shows for this option instead of its backing value. */
    public function label(): string
    {
        return match ($this) {
            self::None => 'None',
            self::Pending => 'Pending',
            self::Completed => 'Completed',
            self::Failed => 'Failed',
        };
    }
}
