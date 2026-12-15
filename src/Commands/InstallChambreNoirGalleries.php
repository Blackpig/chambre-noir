<?php

namespace BlackpigCreatif\ChambreNoir\Commands;

use BlackpigCreatif\Truchement\TruchementServiceProvider;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class InstallChambreNoirGalleries extends Command
{
    protected $signature = 'chambre-noir:install-galleries {--force : Overwrite already published migrations} {--no-migrate : Publish the migrations without running them}';

    protected $description = 'Publish and run the ChambreNoir gallery migrations';

    public function handle(): int
    {
        if (! class_exists(TruchementServiceProvider::class)) {
            $this->error('Galleries need blackpig-creatif/truchement. Run: composer require blackpig-creatif/truchement');

            return self::FAILURE;
        }

        if ($this->galleryTablesExist()) {
            $this->info('The gallery tables already exist. Nothing to install.');
            $this->line('Remember to add ->withGalleries() to the ChambreNoirPlugin in your panel provider.');

            return self::SUCCESS;
        }

        $this->call('vendor:publish', array_filter([
            '--tag' => 'chambre-noir-migrations',
            '--force' => $this->option('force'),
        ]));

        if (! $this->option('no-migrate')) {
            $this->call('migrate');
        }

        $this->newLine();
        $this->info('Galleries installed. Add ->withGalleries() to the ChambreNoirPlugin in your panel provider to show the resource.');

        return self::SUCCESS;
    }

    protected function galleryTablesExist(): bool
    {
        return Schema::hasTable('galleries')
            && Schema::hasTable('gallery_images')
            && Schema::hasTable('galleryables');
    }
}
