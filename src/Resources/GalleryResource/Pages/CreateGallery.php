<?php

namespace BlackpigCreatif\ChambreNoir\Resources\GalleryResource\Pages;

use BlackpigCreatif\ChambreNoir\Resources\GalleryResource;
use BlackpigCreatif\Truchement\Filament\PageLocaleSwitcher;
use Filament\Resources\Pages\CreateRecord;

class CreateGallery extends CreateRecord
{
    protected static string $resource = GalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PageLocaleSwitcher::make(),
        ];
    }
}
