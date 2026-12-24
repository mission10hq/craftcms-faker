<?php

namespace Mission10\CraftcmsFaker\models;

use Illuminate\Support\Collection as IlluminateCollection;

/**
 * An Illuminate collection that also answers the element query calls a Craft 5 navigation template made.
 */
class NavigationCollection extends IlluminateCollection
{
    public function one(): mixed
    {
        return $this->first();
    }

    public function exists(): bool
    {
        return $this->isNotEmpty();
    }

    public function with(mixed $value = null): static
    {
        return $this;
    }

    public function andWith(mixed $value = null): static
    {
        return $this;
    }

    public function eagerly(mixed $value = true): static
    {
        return $this;
    }

    public function limit(int $limit): static
    {
        return $this->take($limit);
    }

    public function offset(int $offset): static
    {
        return $this->skip($offset);
    }

    public function level(int $level): static
    {
        $items = $this->all();

        for ($depth = 1; $depth < $level; $depth++) {
            $items = array_merge([], ...array_map(fn (array $item) => $item['children'] ?? [], array_values($items)));
        }

        return new static($items);
    }
}
