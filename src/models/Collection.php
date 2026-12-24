<?php

namespace Mission10\CraftcmsFaker\models;

use ArrayAccess;
use Countable;
use IteratorAggregate;
use Mission10\CraftcmsFaker\concerns\ReadsLikeAQuery;

class Collection implements Countable, IteratorAggregate, ArrayAccess
{
    use ReadsLikeAQuery;

    protected array $items;

    public function __construct(mixed $items = null)
    {
        $this->items = match (true) {
            $items === null => [],
            is_array($items) => $items,
            is_iterable($items) => iterator_to_array($items),
            default => [$items],
        };
    }

    public function all(): array
    {
        return $this->items;
    }

    public function limit(int $limit): static
    {
        return new static(array_slice($this->items, 0, $limit));
    }

    public function offset(int $offset): static
    {
        return new static(array_slice($this->items, $offset));
    }

    /**
     * Items at the given depth of a tree of items that carry `children`.
     */
    public function level(int $level): static
    {
        $items = $this->items;

        for ($depth = 1; $depth < $level; $depth++) {
            $items = array_merge([], ...array_map(fn ($item) => (array) ($item['children'] ?? []), array_values($items)));
        }

        return new static($items);
    }

    public function add(mixed $item): static
    {
        $this->items = array_merge($this->items, is_array($item) ? $item : [$item]);

        return $this;
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->items[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->items[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if ($offset === null) {
            $this->items[] = $value;
        } else {
            $this->items[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->items[$offset]);
    }
}
