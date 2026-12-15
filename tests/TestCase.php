<?php

namespace BlackpigCreatif\ChambreNoir\Tests;

use BlackpigCreatif\ChambreNoir\ChambreNoirServiceProvider;
use BlackpigCreatif\ChambreNoir\Tests\Fixtures\Filament\AdminPanelProvider;
use BlackpigCreatif\ChambreNoir\Tests\Fixtures\Models\User;
use BlackpigCreatif\Truchement\TruchementServiceProvider;
use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;

class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [
            ActionsServiceProvider::class,
            BladeCaptureDirectiveServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            BladeIconsServiceProvider::class,
            FilamentServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            LivewireServiceProvider::class,
            NotificationsServiceProvider::class,
            SchemasServiceProvider::class,
            SupportServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            TruchementServiceProvider::class,
            ChambreNoirServiceProvider::class,
            AdminPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'mysql');
        $app['config']->set('database.connections.mysql.charset', 'utf8mb4');
        $app['config']->set('database.connections.mysql.collation', 'utf8mb4_unicode_ci');

        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('app.fallback_locale', 'en');
        $app['config']->set('truchement.locales', ['en' => 'English', 'fr' => 'Français', 'nl' => 'Nederlands']);

        // Testbench's loadMigrationsFrom() migrates outside RefreshDatabase's transaction and
        // deadlocks MySQL on metadata locks, so fixtures go straight onto the migrator.
        $app->afterResolving('migrator', function (Migrator $migrator): void {
            $migrator->path(__DIR__ . '/Fixtures/migrations');
            $migrator->path(__DIR__ . '/../database/migrations');
        });
    }
}
