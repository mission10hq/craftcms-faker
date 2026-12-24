<?php

namespace Mission10\CraftcmsFaker\models;

use ArrayAccess;
use Countable;
use CraftCms\Cms\Asset\Data\AssetTransformResult;
use IteratorAggregate;
use Mission10\CraftcmsFaker\concerns\HasAttributes;
use Mission10\CraftcmsFaker\concerns\ReadsLikeAQuery;
use Mission10\CraftcmsFaker\Faker;
use Mission10\CraftcmsFaker\models\cms\Settings;
use Stringable;

/**
 * Stands in for an asset, and for the query or collection an assets field returns, so one() and all() work.
 */
class Asset implements ArrayAccess, Countable, IteratorAggregate, Stringable
{
    use HasAttributes;
    use ReadsLikeAQuery;

    private const MIME_TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'avif' => 'image/avif',
        'svg' => 'image/svg+xml',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
    ];

    protected array $options;

    private string $source;

    private int $width;

    private int $height;

    private ?string $url;

    private ?string $videoUrl = null;

    private string $kind;

    private string $extension;

    /**
     * @param  array  $options  url, title, alt, kind, source, width, height, id, text
     * @param  array  $customFields  Values readable as `asset.handle`
     */
    public function __construct(array $options = [], array $customFields = [])
    {
        $this->options = $options;
        $this->kind = (string) ($options['kind'] ?? 'image');
        $isVideo = $this->kind === 'video';
        $this->width = self::dimension($options['width'] ?? null, $isVideo ? 960 : 200);
        $this->height = self::dimension($options['height'] ?? null, $isVideo ? 540 : 200);
        $this->url = isset($options['url']) && $options['url'] !== '' ? (string) $options['url'] : null;
        $this->source = Settings::normaliseSource($options['source'] ?? Faker::getInstance()->getSettings()->getSource());
        $this->extension = $this->url !== null
            ? strtolower(pathinfo((string) parse_url($this->url, PHP_URL_PATH), PATHINFO_EXTENSION))
            : match (true) {
                $isVideo => 'mp4',
                $this->source === 'picsum' => 'jpg',
                $this->source === 'placeholder' => 'png',
                default => 'svg',
            };

        foreach ($customFields as $handle => $value) {
            $this->attributes[$handle] = $value;
        }
    }

    public function exportOptions(): array
    {
        return $this->options;
    }

    public function all(): array
    {
        return [$this];
    }

    public function __toString(): string
    {
        return $this->getTitle();
    }

    public function getTitle(): string
    {
        return (string) ($this->options['title'] ?? 'Default asset title');
    }

    public function getAlt(): string
    {
        return (string) ($this->options['alt'] ?? $this->getTitle());
    }

    public function getKind(): string
    {
        return $this->kind;
    }

    public function getExtension(): string
    {
        return $this->extension;
    }

    public function getFilename(bool $withExtension = true): string
    {
        $name = 'fake-'.$this->kind;

        return $withExtension && $this->extension !== '' ? $name.'.'.$this->extension : $name;
    }

    public function getMimeType(mixed $transform = null): ?string
    {
        return self::MIME_TYPES[$this->extension] ?? null;
    }

    public function getWidth(mixed $transform = null): int
    {
        return $this->transformedSize($transform)[0];
    }

    public function getHeight(mixed $transform = null): int
    {
        return $this->transformedSize($transform)[1];
    }

    public function getDimensions(): string
    {
        return $this->width.' × '.$this->height;
    }

    public function getUrl(mixed $transform = null): ?string
    {
        if ($this->url !== null) {
            return $this->url;
        }

        if ($this->kind === 'video') {
            return $this->videoUrl ??= Faker::getInstance()->getSettings()->getFakeVideoUrl();
        }

        [$width, $height] = $this->transformedSize($transform);

        return Faker::getInstance()->getSettings()->getFakeImageUrl(
            $this->source,
            $width,
            $height,
            isset($this->options['id']) ? (string) $this->options['id'] : null,
            isset($this->options['text']) ? (string) $this->options['text'] : null,
        );
    }

    public function transform(mixed $transform): AssetTransformResult
    {
        [$width, $height] = $this->transformedSize($transform);

        return new AssetTransformResult(
            url: (string) $this->getUrl($transform),
            mimeType: (string) $this->getMimeType(),
            filename: $this->getFilename(),
            width: $width,
            height: $height,
        );
    }

    /**
     * @param  list<string|int>  $sizes  Widths such as '320w', or multipliers such as '2x'
     */
    public function getSrcset(array $sizes, mixed $transform = null): string|false
    {
        $urls = $this->getUrlsBySize($sizes, $transform);

        if ($urls === []) {
            return false;
        }

        $srcset = [];
        foreach ($urls as $size => $url) {
            $srcset[] = $size === '1x' ? $url : $url.' '.$size;
        }

        return implode(', ', $srcset);
    }

    /**
     * @param  list<string|int>  $sizes
     * @return array<string, string>
     */
    public function getUrlsBySize(array $sizes, mixed $transform = null): array
    {
        if ($this->kind === 'video') {
            return [];
        }

        $base = self::transformArray($transform);
        $baseWidth = $this->getWidth($transform);
        $baseHeight = $this->getHeight($transform);
        $urls = [];

        foreach ($sizes as $size) {
            if (! preg_match('/^(\d+(?:\.\d+)?)([wx]?)$/', (string) $size, $match) || (float) $match[1] <= 0) {
                continue;
            }

            if ($match[2] === 'x') {
                $scaled = ['width' => (int) round($baseWidth * (float) $match[1]), 'height' => (int) round($baseHeight * (float) $match[1])];
                $label = $match[1].'x';
            } else {
                $scaled = ['width' => (int) $match[1]];
                if (isset($base['width'], $base['height'])) {
                    $scaled['height'] = (int) round($base['height'] * $scaled['width'] / $base['width']);
                }
                $label = $match[1].'w';
            }

            $urls[$label] = $this->getUrl($scaled + $base);
        }

        return $urls;
    }

    /**
     * Changes the size the asset reports and renders at.
     */
    public function setTransform(mixed $transform = null): static
    {
        [$this->width, $this->height] = $this->transformedSize($transform);

        return $this;
    }

    /**
     * @return array{int, int}
     */
    protected function transformedSize(mixed $transform): array
    {
        $spec = self::transformArray($transform);
        $width = self::positiveInt($spec['width'] ?? null);
        $height = self::positiveInt($spec['height'] ?? null);

        if ($this->kind === 'video' || (! $width && ! $height)) {
            return [$this->width, $this->height];
        }

        if ($width && $height) {
            if (($spec['mode'] ?? 'crop') === 'fit') {
                $scale = min($width / $this->width, $height / $this->height);

                return [max(1, (int) round($this->width * $scale)), max(1, (int) round($this->height * $scale))];
            }

            return [$width, $height];
        }

        if ($width) {
            return [$width, max(1, (int) round($this->height * $width / $this->width))];
        }

        return [max(1, (int) round($this->width * $height / $this->height)), $height];
    }

    private static function transformArray(mixed $transform): array
    {
        return match (true) {
            is_array($transform) => $transform,
            is_object($transform) => array_filter(
                ['width' => $transform->width ?? null, 'height' => $transform->height ?? null, 'mode' => $transform->mode ?? null],
                fn ($value) => $value !== null,
            ),
            default => [],
        };
    }

    private static function positiveInt(mixed $value): ?int
    {
        return is_numeric($value) && (int) $value > 0 ? min((int) $value, 8000) : null;
    }

    private static function dimension(mixed $value, int $default): int
    {
        return self::positiveInt($value) ?? $default;
    }
}
