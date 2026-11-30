<?php

use Schemastud\DataSchemas\Generators\Generator;
use Splicewire\Composition\Music\MusicIntent;

/**
 * particle-editor 46 step 6: `feel`'s description named `Feel::fromArray`, which no package declares. It now names
 * what reads it: the one-shot bank descriptor (engine-music `Oneshot/OneshotRequest.php`) and the generative render's
 * vendor style tags (tower `FalMusicAdapter`, through the per-cell render).
 */
it('describes feel by what reads it, not by a Feel class that does not exist', function () {
    config()->set('data-schemas.base_uri', 'https://app.splicewire.com/schemas');
    $schema = app(Generator::class)->generate(new ReflectionClass(MusicIntent::class));
    $description = $schema['properties']['feel']['description'] ?? null;

    expect($description)->toBeString()
        ->not->toContain('Feel::fromArray')
        ->toContain('bank descriptor')
        ->toContain('vendor style tags');
});
