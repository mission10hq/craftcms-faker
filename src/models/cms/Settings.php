<?php

namespace Mission10\CraftcmsFaker\models\cms;

use CraftCms\Cms\Plugin\PluginSettings;
use CraftCms\Cms\Support\Env;
use Mission10\CraftcmsFaker\Faker;
use Mission10\CraftcmsFaker\support\Placeholders;

class Settings extends PluginSettings
{
    public const DEFAULT_SOURCE = 'gradient';

    public const SOURCES = ['gradient', 'local', 'picsum', 'placeholder'];

    public ?string $source = self::DEFAULT_SOURCE;

    /**
     * Anything blank or unknown, including the retired "unsplash", becomes the offline default.
     */
    public static function normaliseSource(?string $source): string
    {
        $source = strtolower(trim((string) $source));

        if ($source === 'dummyimage') {
            $source = 'placeholder';
        }

        return in_array($source, self::SOURCES, true) ? $source : self::DEFAULT_SOURCE;
    }

    public function getSource(): string
    {
        return self::normaliseSource(Env::parse($this->source));
    }

    public function getFakeImageUrl(?string $source = null, int $width = 200, int $height = 200, ?string $id = null, ?string $text = null): string
    {
        $source = $source === null ? $this->getSource() : self::normaliseSource($source);

        return match ($source) {
            'local' => Placeholders::flatDataUri($width, $height, $text),
            'picsum' => 'https://picsum.photos/'.($id !== null && ctype_digit($id) ? 'id/'.$id.'/' : '').$width.'/'.$height,
            'placeholder' => 'https://dummyimage.com/'.$width.'x'.$height.'/bdbdbd/f5f5f5?text='.rawurlencode($text !== null && $text !== '' ? $text : $width.' x '.$height),
            default => Placeholders::dataUri($width, $height, $text),
        };
    }

    public function getFakeVideoUrl(): string
    {
        return Faker::getInstance()->asset('video/'.['light', 'dark'][array_rand(['light', 'dark'])].'.mp4');
    }
}
