<?php

use AzGasim\FilamentUnsavedChangesModal\FilamentUnsavedChangesModalPlugin;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;

it('registers unsaved changes modal render hooks on the panel', function () {
    $panel = Panel::make()
        ->id('admin')
        ->path('admin');

    expect(FilamentView::hasRenderHook(PanelsRenderHook::PAGE_START))->toBeFalse()
        ->and(FilamentView::hasRenderHook(PanelsRenderHook::BODY_END))->toBeFalse();

    FilamentUnsavedChangesModalPlugin::make()->register($panel);

    // Same step Filament runs when the panel boots; avoids depending on how the panel stores hooks internally.
    (new ReflectionMethod($panel, 'registerRenderHooks'))->invoke($panel);

    expect(FilamentView::hasRenderHook(PanelsRenderHook::PAGE_START))->toBeTrue()
        ->and(FilamentView::hasRenderHook(PanelsRenderHook::BODY_END))->toBeTrue();
});
