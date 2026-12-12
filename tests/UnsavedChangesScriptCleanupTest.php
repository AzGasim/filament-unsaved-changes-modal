<?php

it('removes its listeners when the livewire component is cleaned up', function (): void {
    $path = dirname(__DIR__) . '/resources/views/hooks/unsaved-changes-script-overrides.blade.php';
    $contents = file_get_contents($path);

    expect($contents)->toBeString()
        ->and($contents)->toContain("typeof \$wire?.__instance?.addCleanup === 'function'")
        ->and($contents)->toContain('$wire.__instance.addCleanup(')
        ->and($contents)->toContain('target.removeEventListener(type, handler, options)')
        ->and($contents)->toContain('if (window.filamentUnsavedChangesModal === api)')
        ->and($contents)->not->toContain('document.addEventListener(')
        ->and($contents)->not->toContain('window.addEventListener(');
});
