<?php

namespace Mission10\CraftcmsFaker\models;

use Stringable;
use Twig\Markup;

/**
 * Stands in for the link field value, `CraftCms\Cms\Field\Data\LinkData`.
 */
class Link implements Stringable
{
    public ?string $urlSuffix;

    public ?string $target;

    public ?string $title;

    public ?string $class;

    public ?string $id;

    public ?string $rel;

    public ?string $ariaLabel;

    public bool $download;

    private string $value;

    private string $label;

    private string $type;

    private mixed $element;

    /**
     * @param  array  $attributes  url, text (or label), target, type, element, urlSuffix, title, class, id, rel, ariaLabel, download
     */
    public function __construct(array $attributes = [])
    {
        $this->value = (string) ($attributes['url'] ?? '#');
        $this->label = (string) ($attributes['label'] ?? $attributes['text'] ?? 'Learn more');
        $this->type = (string) ($attributes['type'] ?? 'url');
        $this->element = $attributes['element'] ?? null;
        $this->download = (bool) ($attributes['download'] ?? false);

        foreach (['urlSuffix', 'target', 'title', 'class', 'id', 'rel', 'ariaLabel'] as $name) {
            $this->$name = isset($attributes[$name]) ? (string) $attributes[$name] : null;
        }
    }

    public function __toString(): string
    {
        return $this->getUrl();
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getUrl(bool $anyStatus = true): string
    {
        return $this->value === '' ? '' : $this->value.($this->urlSuffix ?? '');
    }

    public function getLabel(?bool $custom = null): ?string
    {
        return $this->label;
    }

    public function getText(): string
    {
        return $this->label;
    }

    public function getElement(): mixed
    {
        return $this->element;
    }

    public function getElementQuery(): mixed
    {
        return null;
    }

    public function isEmpty(): bool
    {
        return $this->getUrl() === '';
    }

    public function getAttributes(): ?array
    {
        $url = $this->getUrl();

        if ($url === '') {
            return null;
        }

        return [
            'href' => $url,
            'target' => $this->target,
            'title' => $this->title,
            'class' => $this->class,
            'id' => $this->id,
            'rel' => $this->rel,
            'aria' => ['label' => $this->ariaLabel],
            'download' => $this->download,
        ];
    }

    public function getLink(): Markup
    {
        $attributes = $this->getAttributes();

        if ($attributes === null) {
            return new Markup('', 'UTF-8');
        }

        $label = $this->label === '' ? $this->getUrl() : $this->label;
        $attributes['aria-label'] = $attributes['aria']['label'];
        unset($attributes['aria']);

        return new Markup('<a'.self::renderAttributes($attributes).'>'.self::escape($label).'</a>', 'UTF-8');
    }

    /**
     * The `href` and `target` attributes as a string, with any extras, for use inside an `<a>` tag.
     */
    public function getLinkAttributes(?array $extraAttributes = null): Markup
    {
        $attributes = ['href' => $this->getUrl(), 'target' => $this->target];

        return new Markup(ltrim(self::renderAttributes($attributes + ($extraAttributes ?? []))), 'UTF-8');
    }

    private static function renderAttributes(array $attributes): string
    {
        $html = '';

        foreach ($attributes as $name => $value) {
            if ($value === null || $value === false || $value === '') {
                continue;
            }

            $html .= $value === true ? ' '.self::escape((string) $name) : ' '.self::escape((string) $name).'="'.self::escape((string) $value).'"';
        }

        return $html;
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
