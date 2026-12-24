<?php

namespace Mission10\CraftcmsFaker\concerns;

use ArrayIterator;
use Traversable;

/**
 * Lets a fake be read the way a Craft 6 relation or Matrix value can be: as an element query or as an
 * element collection. Everything is built on all().
 */
trait ReadsLikeAQuery
{
    abstract public function all(): array;

    public function one(): mixed
    {
        return $this->first();
    }

    public function first(): mixed
    {
        $all = $this->all();

        return $all === [] ? null : $all[array_key_first($all)];
    }

    public function last(): mixed
    {
        $all = $this->all();

        return $all === [] ? null : $all[array_key_last($all)];
    }

    public function nth(int $n): mixed
    {
        return array_values($this->all())[$n] ?? null;
    }

    public function count(): int
    {
        return count($this->all());
    }

    public function exists(): bool
    {
        return $this->count() > 0;
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    public function isNotEmpty(): bool
    {
        return $this->count() > 0;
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

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->all());
    }
}
