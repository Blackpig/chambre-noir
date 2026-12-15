<?php

use BlackpigCreatif\Atelier\AtelierServiceProvider;
use BlackpigCreatif\ChambreNoir\Atelier\GalleriesBlock;
use BlackpigCreatif\ChambreNoir\ChambreNoirPlugin;
use BlackpigCreatif\ChambreNoir\Resources\GalleryResource;
use Filament\Facades\Filament;
use Filament\Panel;

it('does not register the gallery resource or Atelier block without withGalleries()', function (): void {
    config(['atelier.blocks' => []]);
    $panel = Panel::make()->id('plain');

    ChambreNoirPlugin::make()->register($panel);

    expect($panel->getResources())->not->toContain(GalleryResource::class)
        ->and(config('atelier.blocks'))->toBe([]);
});

it('registers the gallery resource with withGalleries()', function (): void {
    $panel = Panel::make()->id('galleries');

    (new ChambreNoirPlugin)->withGalleries()->register($panel);

    expect($panel->getResources())->toContain(GalleryResource::class);
});

it('can switch galleries off with a false condition', function (): void {
    $panel = Panel::make()->id('off');

    (new ChambreNoirPlugin)->withGalleries(false)->register($panel);

    expect($panel->getResources())->not->toContain(GalleryResource::class);
});

it('registers the gallery resource on the fixture panel', function (): void {
    expect(Filament::getPanel('admin')->getResources())->toContain(GalleryResource::class);
});

it('registers the Atelier block once when Atelier is installed', function (): void {
    if (! class_exists(AtelierServiceProvider::class)) {
        $this->markTestSkipped('Atelier is not installed.');
    }

    config(['atelier.blocks' => []]);
    $plugin = (new ChambreNoirPlugin)->withGalleries();

    $plugin->register(Panel::make()->id('a'));
    $plugin->register(Panel::make()->id('b'));

    expect(config('atelier.blocks'))->toBe([GalleriesBlock::class]);
});

it('install command reports tables already exist', function (): void {
    $this->artisan('chambre-noir:install-galleries')
        ->expectsOutputToContain('already exist')
        ->assertSuccessful();
});
