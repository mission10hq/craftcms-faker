<?php

namespace Mission10\CraftcmsFaker\models;

use ArrayAccess;
use Countable;
use DateTimeImmutable;
use IteratorAggregate;
use Mission10\CraftcmsFaker\concerns\HasAttributes;
use Mission10\CraftcmsFaker\concerns\ReadsLikeAQuery;
use Stringable;
use stdClass;

/**
 * Stands in for an entry, and for the query an entries field returns. Every attribute reads as
 * `entry.handle`; title, slug, url and postDate get defaults.
 */
class Entry implements ArrayAccess, Countable, IteratorAggregate, Stringable
{
    use HasAttributes;
    use ReadsLikeAQuery;

    public function __construct(?array $attributes = null)
    {
        $this->attributes = ($attributes ?? []) + [
            'title' => 'Fake entry',
            'postDate' => new DateTimeImmutable('2026-01-01 09:00:00'),
            'slug' => 'fake-entry',
            'url' => '#',
        ];
    }

    public function all(): array
    {
        return [$this];
    }

    public function __toString(): string
    {
        return (string) $this->attributes['title'];
    }

    public function getTitle(): string
    {
        return (string) $this->attributes['title'];
    }

    public function getUrl(): ?string
    {
        return $this->attributes['url'];
    }

    public function getThumbnail(): mixed
    {
        return $this->attributes['image'] ?? null;
    }

    public function get(): stdClass
    {
        return (object) $this->attributes;
    }
}
