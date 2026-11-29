<?php

namespace Splicewire\Composition\Music\Notation;

use Schemastud\DataSchemas\Attributes\Title;
use Schemastud\DataSchemas\Contracts\ProvidesEnumLabel;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * One notation output a caller asks for (music-capability-lift ticket 02 Q2). `formats` is required and
 * non-empty; there is no default. MusicXML is always produced internally as the engraving source, but is
 * stored only when asked for; SVG is one artifact per page; PDF is assembled from those pages; `chart` is
 * Markdown in the owner's chord-sheet format; `comp_midi` is the piano comp (both hands, no melody)
 * as a Standard MIDI File, stored as `notation`-collection media (music-capability-lift ticket 53).
 */
#[TypeScript, Title('Notation format')]
enum NotationFormat: string implements ProvidesEnumLabel
{
    case MusicXml = 'musicxml';
    case Svg = 'svg';
    case Pdf = 'pdf';
    case Chart = 'chart';
    case CompMidi = 'comp_midi';

    /** The case's rendered label (launch 291, APP-09b): what a host shows for this option instead of its backing value. */
    public function label(): string
    {
        return match ($this) {
            self::MusicXml => 'MusicXML',
            self::Svg => 'SVG',
            self::Pdf => 'PDF',
            self::Chart => 'Chart',
            self::CompMidi => 'Comp MIDI',
        };
    }

    /** Whether this format is paged engraving (where a lyric block can print). */
    public function isPaged(): bool
    {
        return $this === self::Svg || $this === self::Pdf;
    }
}
