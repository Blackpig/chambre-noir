<?php

namespace BlackpigCreatif\ChambreNoir;

use BlackpigCreatif\Atelier\AtelierServiceProvider;
use BlackpigCreatif\ChambreNoir\Atelier\GalleriesBlock;
use BlackpigCreatif\ChambreNoir\Resources\GalleryResource;
use BlackpigCreatif\Truchement\TruchementServiceProvider;
use Filament\Contracts\Plugin;
use Filament\Panel;
use RuntimeException;

class ChambreNoirPlugin implements Plugin
{
    protected bool $hasGalleries = false;

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'chambre-noir';
    }

    public function withGalleries(bool $condition = true): static
    {
        if ($condition && ! class_exists(TruchementServiceProvider::class)) {
            throw new RuntimeException(
                'ChambreNoir galleries need blackpig-creatif/truchement. Run: composer require blackpig-creatif/truchement'
            );
        }

        $this->hasGalleries = $condition;

        return $this;
    }

    public function hasGalleries(): bool
    {
        return $this->hasGalleries;
    }

    public function register(Panel $panel): void
    {
        if (! $this->hasGalleries) {
            return;
        }

        $panel->resources([
            GalleryResource::class,
        ]);

        $this->registerAtelierBlock();
    }

    public function boot(Panel $panel): void {}

    protected function registerAtelierBlock(): void
    {
        if (! class_exists(AtelierServiceProvider::class)) {
            return;
        }

        $blocks = config('atelier.blocks', []);

        if (in_array(GalleriesBlock::class, $blocks, true)) {
            return;
        }

        config(['atelier.blocks' => [...$blocks, GalleriesBlock::class]]);
    }
}
