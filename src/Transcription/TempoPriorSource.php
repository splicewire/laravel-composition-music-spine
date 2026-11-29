<?php

namespace Splicewire\Composition\Music\Transcription;

use Schemastud\DataSchemas\Attributes\Title;
use Schemastud\DataSchemas\Contracts\ProvidesEnumLabel;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * Where a draft's tempo prior came from (music-capability-lift ticket 08 Q6), in precedence order: the owner's
 * request, then the plan's tempo, then the drum stem's. A run with none of them records no prior at all.
 */
#[TypeScript, Title('Tempo prior source')]
enum TempoPriorSource: string implements ProvidesEnumLabel
{
    case Owner = 'owner';
    case Plan = 'plan';
    case Drums = 'drums';

    /** The case's rendered label (launch 291, APP-09b): what a host shows for this option instead of its backing value. */
    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Owner',
            self::Plan => 'Plan',
            self::Drums => 'Drums',
        };
    }
}
