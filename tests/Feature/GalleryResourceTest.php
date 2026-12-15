<?php

use BlackpigCreatif\ChambreNoir\Models\Gallery;
use BlackpigCreatif\ChambreNoir\Resources\GalleryResource\Pages\CreateGallery;
use BlackpigCreatif\ChambreNoir\Resources\GalleryResource\Pages\EditGallery;
use BlackpigCreatif\ChambreNoir\Resources\GalleryResource\Pages\ListGalleries;
use BlackpigCreatif\ChambreNoir\Tests\Fixtures\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->actingAs(User::create(['name' => 'Test', 'email' => 'test@example.com', 'password' => 'secret']));
});

function storedTitle(Gallery $gallery): array
{
    return json_decode(DB::table('galleries')->where('id', $gallery->id)->value('title'), true);
}

it('creates a gallery with every configured locale', function (): void {
    Livewire::test(CreateGallery::class)
        ->fillForm([
            'title' => ['_t' => ['en' => 'Workshops', 'fr' => 'Ateliers', 'nl' => 'Werkplaatsen']],
            'slug' => 'workshops',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(storedTitle(Gallery::first()))->toEqual(['en' => 'Workshops', 'fr' => 'Ateliers', 'nl' => 'Werkplaatsen']);
});

it('requires the title in the default locale only', function (): void {
    Livewire::test(CreateGallery::class)
        ->fillForm(['title' => ['_t' => ['en' => '', 'fr' => 'Ateliers']], 'slug' => 'ateliers'])
        ->call('create')
        ->assertHasFormErrors(['title._t.en' => 'required'])
        ->assertHasNoFormErrors(['title._t.fr', 'title._t.nl']);
});

it('fills the slug from the default locale title whichever locale is edited', function (): void {
    Livewire::test(CreateGallery::class)
        ->fillForm(['title' => ['_t' => ['en' => 'Summer Retreat']]])
        ->assertSchemaStateSet(['slug' => 'summer-retreat'])
        ->fillForm(['title' => ['_t' => ['en' => 'Summer Retreat', 'fr' => "Retraite d'été"]]])
        ->assertSchemaStateSet(['slug' => 'summer-retreat']);
});

it('keeps Dutch when an existing gallery is edited', function (): void {
    $gallery = Gallery::create([
        'title' => ['en' => 'Workshops', 'fr' => 'Ateliers', 'nl' => 'Werkplaatsen'],
        'slug' => 'workshops',
    ]);

    Livewire::test(EditGallery::class, ['record' => $gallery->getRouteKey()])
        ->assertSchemaStateSet(['title' => ['_t' => ['en' => 'Workshops', 'fr' => 'Ateliers', 'nl' => 'Werkplaatsen']]])
        ->fillForm(['title' => ['_t' => ['en' => 'Our workshops', 'fr' => 'Ateliers', 'nl' => 'Werkplaatsen']]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(storedTitle($gallery))->toEqual(['en' => 'Our workshops', 'fr' => 'Ateliers', 'nl' => 'Werkplaatsen']);
});

it('keeps a stored locale the app no longer configures', function (): void {
    $gallery = Gallery::create(['title' => ['en' => 'Workshops', 'de' => 'Werkstätten'], 'slug' => 'workshops']);

    Livewire::test(EditGallery::class, ['record' => $gallery->getRouteKey()])
        ->fillForm(['title' => ['_t' => ['en' => 'Our workshops']]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(storedTitle($gallery))->toEqual(['en' => 'Our workshops', 'de' => 'Werkstätten']);
});

it('derives the slug from the default locale when none is given', function (): void {
    app()->setLocale('fr');

    $gallery = Gallery::create(['title' => ['fr' => 'Ateliers', 'en' => 'Workshops']]);

    expect($gallery->slug)->toBe('workshops');
});

it('lists, searches and sorts galleries by the current locale title', function (): void {
    app()->setLocale('fr');

    $ete = Gallery::create(['title' => ['en' => 'Summer', 'fr' => 'Été'], 'slug' => 'summer']);
    $hiver = Gallery::create(['title' => ['en' => 'Winter', 'fr' => 'Hiver'], 'slug' => 'winter']);
    $spring = Gallery::create(['title' => ['en' => 'Spring'], 'slug' => 'spring']);

    Livewire::test(ListGalleries::class)
        ->assertSee('Été')
        ->assertSee('Spring')
        ->assertDontSee('Winter')
        ->searchTable('ete')
        ->assertCanSeeTableRecords([$ete])
        ->assertCanNotSeeTableRecords([$hiver, $spring])
        ->searchTable('')
        ->sortTable('title')
        ->assertCanSeeTableRecords([$ete, $hiver, $spring], inOrder: true);
});
