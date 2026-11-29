<?php

use Schemastud\DataSchemas\Attributes\Title;
use Schemastud\DataSchemas\Contracts\ProvidesEnumLabel;

/*
 * Launch 291 (APP-09b): each of these classes is reachable from a particle input/output in a host, and a host's
 * IdentifierLabelTest (`schema.identifier-label`) named it for rendering an identifier as its label. Each declares
 * its own: a #[Title] on Data, or ProvidesEnumLabel on an enum, with a label for every case that is not its value.
 */
it('declares its rendered label (launch 291)', function (string $class) {
    $reflection = new ReflectionClass($class);

    if (! $reflection->isEnum()) {
        expect($reflection->getAttributes(Title::class))->not->toBeEmpty();

        return;
    }

    expect($reflection->implementsInterface(ProvidesEnumLabel::class))->toBeTrue();
    foreach ($class::cases() as $case) {
        expect($case->label())->not->toBe('')->not->toBe($case->value);
    }
})->with([
    'Splicewire\\Composition\\Music\\Augmentation\\AugmentationErrorCode',
    'Splicewire\\Composition\\Music\\Augmentation\\AugmentationRunState',
    'Splicewire\\Composition\\Music\\Notation\\NotationArrangement',
    'Splicewire\\Composition\\Music\\Notation\\NotationFormat',
    'Splicewire\\Composition\\Music\\Notation\\NotationRunState',
    'Splicewire\\Composition\\Music\\Separation\\SeparationRunState',
    'Splicewire\\Composition\\Music\\Synthesis\\SynthesisRunState',
    'Splicewire\\Composition\\Music\\Transcription\\TempoPriorSource',
    'Splicewire\\Composition\\Music\\Transcription\\TranscriptionRunState',
]);
