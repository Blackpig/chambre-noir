<?php

use BlackpigCreatif\ChambreNoir\Forms\Components\GalleryPickerField;
use BlackpigCreatif\ChambreNoir\Models\Gallery;
use BlackpigCreatif\ChambreNoir\Models\GalleryImage;
use BlackpigCreatif\ChambreNoir\Resources\GalleryResource\Pages\EditGallery;
use BlackpigCreatif\ChambreNoir\Resources\GalleryResource\RelationManagers\GalleryImagesRelationManager;
use BlackpigCreatif\ChambreNoir\Tests\Fixtures\Models\Article;
use BlackpigCreatif\ChambreNoir\Tests\Fixtures\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->actingAs(User::create(['name' => 'Test', 'email' => 'test@example.com', 'password' => 'secret']));

    $this->gallery = Gallery::create(['title' => ['en' => 'Workshops'], 'slug' => 'workshops', 'is_active' => true]);
});

function imageFor(Gallery $gallery, array $caption): GalleryImage
{
    return $gallery->images()->create([
        'image' => ['original' => 'galleries/workshops/a.jpg', 'conversions' => []],
        'caption' => $caption,
    ]);
}

it('keeps Dutch when a caption is edited', function (): void {
    $image = imageFor($this->gallery, ['en' => 'Clay', 'fr' => 'Argile', 'nl' => 'Klei']);

    Livewire::test(GalleryImagesRelationManager::class, ['ownerRecord' => $this->gallery, 'pageClass' => EditGallery::class])
        ->mountAction(TestAction::make('edit')->table($image))
        ->assertSchemaStateSet(['caption' => ['_t' => ['en' => 'Clay', 'fr' => 'Argile', 'nl' => 'Klei']]])
        ->fillForm(['caption' => ['_t' => ['en' => 'Wet clay', 'fr' => 'Argile', 'nl' => 'Klei']]])
        ->callMountedAction()
        ->assertHasNoFormErrors();

    expect(json_decode(DB::table('gallery_images')->where('id', $image->id)->value('caption'), true))
        ->toEqual(['en' => 'Wet clay', 'fr' => 'Argile', 'nl' => 'Klei']);
});

it('does not require a caption in any locale', function (): void {
    $image = imageFor($this->gallery, ['en' => 'Clay']);

    Livewire::test(GalleryImagesRelationManager::class, ['ownerRecord' => $this->gallery, 'pageClass' => EditGallery::class])
        ->callAction(TestAction::make('edit')->table($image), ['caption' => ['_t' => ['en' => '']]])
        ->assertHasNoFormErrors();

    expect($image->refresh()->caption->isEmpty())->toBeTrue();
});

it('shows the caption in the current locale, or the placeholder', function (): void {
    app()->setLocale('nl');
    imageFor($this->gallery, ['en' => 'Clay', 'nl' => 'Klei']);
    imageFor($this->gallery, []);

    Livewire::test(GalleryImagesRelationManager::class, ['ownerRecord' => $this->gallery, 'pageClass' => EditGallery::class])
        ->assertSee('Klei')
        ->assertDontSee('Clay')
        ->assertSee('No caption');
});

function picker(): GalleryPickerField
{
    return GalleryPickerField::make('galleries')
        ->multiple()
        ->container(Schema::make(Livewire::new(EditGallery::class))->model(Article::create(['name' => 'Post'])));
}

it('labels, orders and searches picker options by the current locale title', function (): void {
    app()->setLocale('fr');
    config(['chambre-noir.conversions.square' => ['label' => 'Square']]);

    $this->gallery->update(['title' => ['en' => 'Workshops', 'fr' => 'Ateliers'], 'conversion' => 'square']);
    $retreats = Gallery::create(['title' => ['en' => 'Retreats', 'fr' => 'Retraites'], 'slug' => 'retreats', 'is_active' => true]);
    Gallery::create(['title' => ['en' => 'Abandoned', 'fr' => 'Abandon'], 'slug' => 'abandoned']);

    expect(picker()->getSearchResults('a'))->toBe([
        $this->gallery->id => 'Ateliers (Square)',
        $retreats->id => 'Retraites',
    ])
        ->and(picker()->getSearchResults('ATELIERS'))->toBe([$this->gallery->id => 'Ateliers (Square)'])
        ->and(picker()->getSearchResults('workshops'))->toBe([]);
});

it('labels the selected galleries by the current locale title', function (): void {
    app()->setLocale('fr');
    $this->gallery->update(['title' => ['en' => 'Workshops', 'fr' => 'Ateliers']]);

    expect(picker()->getOptionLabelFromRecord($this->gallery->refresh()))->toBe('Ateliers');
});
