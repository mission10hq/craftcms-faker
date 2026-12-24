<?php

namespace Mission10\CraftcmsFaker\models;
use ArrayAccess;
use Countable;
use IteratorAggregate;
use Mission10\CraftcmsFaker\concerns\HasAttributes;
use Mission10\CraftcmsFaker\concerns\ReadsLikeAQuery;

class Icon implements ArrayAccess, Countable, IteratorAggregate
{
    use HasAttributes;
    use ReadsLikeAQuery;

    public $icon, $sprite, $glyphId, $glyphName, $iconSet, $type, $css, $width, $height;

    public function __construct( $icon = null, $sprite = null, $glyphId = null, $glyphName = null, $iconSet = null, $type = null, $css = null, $width = null, $height = null )
    {
        $this->icon = $icon ?? null;
        $this->sprite = $sprite ?? null;
        $this->glyphId = $glyphId ?? "59389";
        $this->glyphName = $glyphName ?? "unie7fd";
        $this->iconSet = $iconSet ?? "MaterialIconsSharp";
        $this->type = $type ?? "glyph";
        $this->css = $css ?? null;
        $this->width = $width ?? null;
        $this->height = $height ?? null;
    }

    public function __toString()
    {
        if ($this->sprite) {
            return $this->sprite;
        }

        if ($this->glyphId) {
            return $this->getGlyph();
        }

        if ($this->css) {
            return $this->css;
        }

        if ($this->icon) {
            return $this->getUrl();
        }

        return '';
    }

    public function getLength()
    {
        if ((string)$this === '') {
            return 0;
        }

        return (string)$this;
    }

    public function getIsEmpty()
    {
        return !$this->getLength();
    }

    public function all(): array
    {
        return [$this];
    }

    public function getDimensions(): array
    {
        return ['width' => $this->width, 'height' => $this->height];
    }

    public function getUrl(): string
    {
        return (string) $this->icon;
    }

    public function getIconName()
    {
        return ($this->icon) ? pathinfo($this->icon, PATHINFO_FILENAME) : '';
    }

    public function getHasIcon()
    {
        return (bool)$this->icon;
    }

    public function getSerializedValues()
    {
        if ($this->type === 'sprite') {
            return [
                'type' => 'sprite',
                'name' => $this->iconSet,
                'value' => 'sprite:' . $this->iconSet . ':' . $this->sprite,
                'url' => $this->sprite,
                'label' => $this->sprite,
            ];
        } else if ($this->type === 'glyph') {
            return [
                'type' => 'glyph',
                'name' => $this->iconSet,
                'value' => 'glyph:' . $this->iconSet . ':' . $this->glyphId . ':' . $this->glyphName,
                'url' => $this->getGlyph(),
                'label' => $this->glyphName,
            ];
        } else if ($this->type === 'css') {
            return [
                'type' => 'css',
                'name' => $this->iconSet,
                'value' => 'css:' . $this->iconSet . ':' . $this->css,
                'url' => '',
                'classes' => $this->css,
                'label' => $this->css,
            ];
        }

        return [
            'type' => 'svg',
            'value' => $this->icon,
            'url' => $this->getUrl(),
            'label' => $this->getIconName(),
        ];
    }

    public function getGlyph($format = 'charHex')
    {
        $id = (int) $this->glyphId;

        return match ($format) {
            'decimal' => $this->glyphId,
            'hex' => dechex($id),
            'char' => '&#' . $id,
            default => '&#x' . dechex($id),
        };
    }
}
