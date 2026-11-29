<?php

namespace Splicewire\Composition\Music\Transcription;

use Schemastud\DataSchemas\Attributes\Title;
use Schemastud\DataSchemas\Contracts\ProvidesEnumLabel;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * The state the transcription Read op answers for one exact run (music-capability-lift ticket 04 Q2, on ticket 03
 * Q5): `none` (never asked), `pending` (the Task took the queue lock), `completed` (the draft is stored and
 * metered), `failed` (the job failed — an unusable grid, a stage failure — or a pending citation's queue lock is
 * gone, stale). `failed` is terminal per attempt; a new `POST` is the retry.
 */
#[TypeScript, Title('Transcription run state')]
enum TranscriptionRunState: string implements ProvidesEnumLabel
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
