# Changelog

All notable changes to this project will be documented in this file.

## Unreleased (3.0.0)

### Upgrading: galleries are now opt-in

- Add `->withGalleries()` to `ChambreNoirPlugin::make()` in each panel that should show the Gallery resource and its navigation item. Without it the resource and the Atelier `GalleriesBlock` are no longer registered.
- The gallery migrations no longer run automatically. Existing projects that already migrated need do nothing else. New projects run `php artisan chambre-noir:install-galleries`.
- `blackpig-creatif/truchement` is now a `suggest`, not a requirement. Projects using galleries must require it themselves.

### Added

- `ChambreNoirPlugin::withGalleries()` and `chambre-noir:install-galleries`.

### Changed

- The gallery create migrations skip tables that already exist, so publishing them on a project that already migrated is harmless.

- Gallery titles and image captions use Truchement in place of spatie/laravel-translatable. Every locale in `truchement.locales` gets an input, so the gallery and caption forms no longer rebuild titles and captions as `en` and `fr` only, which wiped any other locale (such as `nl`) on every save. Stored data is unchanged, so no migration is needed.
- `$gallery->title` and `$image->caption` now return a `Truchement\Localised` value instead of a string. Use `->in()` for the current locale, or cast to string. `getTranslation()` no longer exists on these models.
- The gallery slug is generated from the default locale title, whichever locale is being edited.
- The gallery table searches and sorts by the current locale title. `GalleryPickerField` labels, orders and searches by it too, case- and accent-insensitively on MySQL.
- Requires PHP 8.4. Galleries need `blackpig-creatif/truchement` ^1.0. `spatie/laravel-translatable` is no longer required.

### Fixed

- `GalleryPickerField` options and search results did not resolve the title to the current locale, and search matched the stored JSON of every locale.

## v2.2.4 (2026-11-27)

### Fixed

- `RetouchMediaUpload` uploads failed on Filament 5.12 with `Property [$undefined] not found on component`. The component shipped a copy of Filament's old file-upload Blade view, and Filament 5.12 moved FileUpload to inline rendering with a new JS config: the upload path is now built from a `statePath` key the copied view never passed, so files were uploaded to `undefined.<key>`. The copied view is gone. `RetouchMediaUpload` now renders through Filament's own markup and appends the attribution inputs in `wrapEmbeddedHtml()`, so Filament changes to the upload component no longer break it. Requires `filament/filament` ^5.12

## v2.2.3 (2026-10-01)

### Fixed

- Replacing a single image no longer deletes the current image before its replacement exists. The new file is processed first, and the old files are only removed once processing has produced a real image. Previously, a save from a form opened before the image last changed (a second browser tab, or a tab that was not reloaded) still held the previous path; ChambreNoir treated it as a new upload, deleted the current files, then found the old file missing and stored the bare dead path, leaving a broken image. A failed conversion had the same effect. Both now keep the current image and log a warning (`ChambreNoir: Kept the current image, the replacement could not be processed`)

## v2.2.2 — 2026-07-01

### Fixed

- `dehydrateStateUsing` closure now uses Filament's injected `$component` parameter instead of the captured `$this`. When `RetouchMediaUpload` is inside a Filament Repeater, `cloneComponents()` mutates the original component's `$container` on every iteration, leaving all closures pointing to the last item's record — causing the last-uploaded image's files to be deleted by the other items' cleanup logic. The injected `$component` is the correct per-item clone, so cleanup and conversion now target the right record in all cases

## v2.2.0 — 2026-05-26

### Added

- Translatable `title` field on `Gallery` model (EN/FR via `spatie/laravel-translatable`)
- Translatable `caption` field on `GalleryImage` model (EN/FR)
- New migration `2026_05_26_000001_make_gallery_titles_translatable` to convert existing string columns to JSON in-place, preserving existing English values
- Locale tabs (English / Français) in the Gallery form and the Gallery Images relation manager
- `spatie/laravel-translatable` added as a package dependency

### Changed

- `galleries.title` and `gallery_images.caption` column definitions updated to `json` in the base create migrations (for new installs)
- Slug generation updated to read the EN translation when auto-generating from title

## v2.1.0 — 2026-03-28

### Added

- First-class Gallery management: `Gallery` and `GalleryImage` models, Filament resource, relation manager, and `GalleryPickerField`
- Per-image sort order (drag-to-reorder in the relation manager)
- Conversion preset registry in config — galleries reference a named preset rather than a raw FQCN

## v2.0.0 — 2026-01-15

### Changed

- Filament v5 and Laravel 13 support
- Dropped support for Laravel 11 and PHP 8.2

## v1.0.1

### Fixed

- Aggressive image cleanup wiping fields on re-save

## v1.0.0

- Initial release
