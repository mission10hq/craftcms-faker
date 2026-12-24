<?php

namespace Mission10\CraftcmsFaker\variables;

use Mission10\CraftcmsFaker\models\Asset;
use Mission10\CraftcmsFaker\models\Collection;
use Mission10\CraftcmsFaker\models\DonkeyTail;
use Mission10\CraftcmsFaker\models\Entry;
use Mission10\CraftcmsFaker\models\Icon;
use Mission10\CraftcmsFaker\models\Link;
use Mission10\CraftcmsFaker\models\NavigationCollection;
use Mission10\CraftcmsFaker\models\SuperTable;

class FakerVariable
{
    public function asset(?array $attributes = null): Asset
    {
        $attributes ??= [];

        return new Asset($attributes, $attributes['customFields'] ?? []);
    }

    public function collection(mixed $items = null): Collection
    {
        return new Collection($items);
    }

    public function supertable(mixed $items = null): SuperTable
    {
        return new SuperTable($items);
    }

    public function link(?array $attributes = null): Link
    {
        return new Link($attributes ?? []);
    }

    public function entry(?array $attributes = null): Entry
    {
        return new Entry($attributes);
    }

    public function donkeytail(?array $attributes = null): DonkeyTail
    {
        $attributes ??= [];
        $image = $attributes['image'] ?? null;

        return new DonkeyTail($attributes, $attributes['pins'] ?? [], $image instanceof Asset ? $image : null);
    }

    /**
     * @param  bool|int  $children  true gives each item three children; a number gives that many
     */
    public function navigation(int $totalItems, bool|int $children = false): NavigationCollection
    {
        $childCount = $children === true ? 3 : max(0, (int) $children);
        $items = [];

        for ($i = 1; $i <= $totalItems; $i++) {
            $items[] = $this->navigationItem('Page '.$i, '#page-'.$i, array_map(
                fn (int $j) => $this->navigationItem('Child '.$j, '#child-'.$j),
                $childCount > 0 ? range(1, $childCount) : [],
            ));
        }

        return new NavigationCollection($items);
    }

    public function icon($icon = null, $sprite = null, $glyphId = null, $glyphName = null, $iconSet = null, $type = null, $css = null, $width = null, $height = null): Icon
    {
        return new Icon($icon, $sprite, $glyphId, $glyphName, $iconSet, $type, $css, $width, $height);
    }

    private function navigationItem(string $title, string $url, array $children = []): array
    {
        return [
            'title' => $title,
            'url' => $url,
            'newWindow' => false,
            'displayAsButton' => false,
            'screenDisplay' => 'desktopMobile',
            'embedCode' => null,
            'cta' => null,
            'children' => $children,
        ];
    }
}
