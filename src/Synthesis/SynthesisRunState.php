<?php

namespace Splicewire\Composition\Music\Synthesis;

use Schemastud\DataSchemas\Attributes\Title;
use Schemastud\DataSchemas\Contracts\ProvidesEnumLabel;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Splicewire\Composition\Music\Separation\SeparationRunState;

/**
 * The state the synthesis Read op answers for one exact run key (music-capability-lift ticket 16 Q5, Q17), as the
 * separation pair has it ({@see SeparationRunState}): `none` (no citation for the key — on an exact key the caller
 * holds, terminal), `pending` (admitted, not yet finished), `completed` (the composite is stored and metered),
 * `failed` (the job failed, or the run went stale). `failed` is terminal per attempt; a new `POST` is the retry.
 */
#[TypeScript, Title('Synthesis run state')]
enum SynthesisRunState: string implements ProvidesEnumLabel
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
