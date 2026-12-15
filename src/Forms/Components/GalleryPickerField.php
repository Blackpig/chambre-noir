<?php

namespace BlackpigCreatif\ChambreNoir\Forms\Components;

use BlackpigCreatif\ChambreNoir\Models\Gallery;
use Closure;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;

class GalleryPickerField extends Select
{
    protected bool | Closure $includeUnpublished = false;

    protected ?string $conversionFilter = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->relationship('galleries', 'title', function (Builder $query): Builder {
            $includeUnpublished = $this->evaluate($this->includeUnpublished);

            if (! $includeUnpublished) {
                $query->where('is_active', true);
            }

            if ($this->conversionFilter !== null) {
                $query->where('conversion', $this->conversionFilter);
            }

            return $query->orderByLocalised('title');
        });

        // Filament would pluck the stored locale map as the label.
        $this->getOptionLabelFromRecordUsing(fn (Gallery $gallery): string => static::labelFor($gallery));
    }

    // Filament searches the raw JSON column, which matches every locale and is case-sensitive on MySQL.
    #[\Override]
    public function applySearchConstraint(Builder $query, string $search): Builder
    {
        return $query->whereLocalisedLike($query->qualifyColumn('title'), $search);
    }

    protected static function labelFor(Gallery $gallery): string
    {
        $title = (string) $gallery->title->in();

        $conversionLabel = $gallery->conversion
            ? config("chambre-noir.conversions.{$gallery->conversion}.label", $gallery->conversion)
            : null;

        return $conversionLabel ? "{$title} ({$conversionLabel})" : $title;
    }

    public function unpublished(bool | Closure $value = true): static
    {
        $this->includeUnpublished = $value;

        return $this;
    }

    public function conversion(string $key): static
    {
        $this->conversionFilter = $key;

        return $this;
    }
}
