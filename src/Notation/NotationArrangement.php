<?php

namespace Splicewire\Composition\Music\Notation;

use Schemastud\DataSchemas\Attributes\Title;
use Schemastud\DataSchemas\Contracts\ProvidesEnumLabel;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * What the score engraves (music-capability-lift ticket 02 Q3): a one-staff lead sheet (melody, chord
 * symbols above, syllables below) or a piano grand staff (the melody as the right hand's top voice over a
 * comp voiced in PHP).
 */
#[TypeScript, Title('Notation arrangement')]
enum NotationArrangement: string implements ProvidesEnumLabel
{
    case LeadSheet = 'lead_sheet';
    case Piano = 'piano';

    /** The case's rendered label (launch 291, APP-09b): what a host shows for this option instead of its backing value. */
    public function label(): string
    {
        return match ($this) {
            self::LeadSheet => 'Lead sheet',
            self::Piano => 'Piano',
        };
    }
}
