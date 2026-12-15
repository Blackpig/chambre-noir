<?php

namespace BlackpigCreatif\ChambreNoir;

use BlackpigCreatif\ChambreNoir\Commands\InstallChambreNoirGalleries;
use BlackpigCreatif\ChambreNoir\Commands\MakeChambreNoirConversion;
use BlackpigCreatif\ChambreNoir\Commands\RegenerateChambreNoirImages;
use BlackpigCreatif\ChambreNoir\Commands\Support\BlockImageDiscoverer;
use BlackpigCreatif\ChambreNoir\Commands\Support\ImageDiscoveryService;
use BlackpigCreatif\ChambreNoir\Commands\Support\ImageRegenerationService;
use BlackpigCreatif\ChambreNoir\Commands\Support\ModelImageDiscoverer;
use BlackpigCreatif\ChambreNoir\Services\ImageCleanupService;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class ChambreNoirServiceProvider extends PackageServiceProvider
{
    public static string $name = 'chambre-noir';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews()
            // Gallery migrations are publish-only: chambre-noir:install-galleries publishes and runs them.
            ->hasMigrations([
                '2026_03_28_000001_create_galleries_table',
                '2026_03_28_000002_create_gallery_images_table',
                '2026_03_28_000003_create_galleryables_table',
                '2026_05_26_000001_make_gallery_titles_translatable',
            ])
            ->hasCommands([
                InstallChambreNoirGalleries::class,
                MakeChambreNoirConversion::class,
                RegenerateChambreNoirImages::class,
            ]);
    }

    public function packageRegistered(): void
    {
        // Register regeneration services
        $this->app->singleton(ModelImageDiscoverer::class);
        $this->app->singleton(BlockImageDiscoverer::class);
        $this->app->singleton(ImageDiscoveryService::class);
        $this->app->singleton(ImageRegenerationService::class);

        // Register cleanup service for models and blocks
        $this->app->singleton(ImageCleanupService::class);
    }
}
