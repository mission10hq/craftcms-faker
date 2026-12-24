<?php

namespace Mission10\CraftcmsFaker\support;

/**
 * Marbled bands in the Mission10 palette with the size printed in the middle, as an inline SVG, so no
 * request leaves the page. The bend is seeded from the size and label, so equal placeholders match.
 */
class Placeholders
{
    private const GROUND = '#020006';

    private const BANDS = ['#2a17c8', '#6c4dc0', '#c38be0', '#ecc3dc', '#7a96f0', '#1f8fc4'];

    public static function dataUri(int $width, int $height, ?string $text = null): string
    {
        $seed = crc32($width.'x'.$height.$text);
        $span = max($width, $height);
        $count = count(self::BANDS);

        $stops = '';
        foreach (array_merge(self::BANDS, self::BANDS) as $i => $colour) {
            $stops .= '<stop offset="'.round($i / (2 * $count - 1), 3).'" stop-color="'.$colour.'"/>';
        }

        $label = htmlspecialchars($text !== null && $text !== '' ? $text : $width.' × '.$height, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
        $size = max(12, min(44, (int) round(min($width, $height) / 10)));
        $ground = self::GROUND;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$width.'" height="'.$height.'" viewBox="0 0 '.$width.' '.$height.'" preserveAspectRatio="xMidYMid slice">'
            .'<defs>'
            .'<linearGradient id="b" gradientTransform="rotate('.($seed % 180).' .5 .5)">'.$stops.'</linearGradient>'
            .'<radialGradient id="v" r=".75"><stop offset=".35" stop-color="'.$ground.'" stop-opacity="0"/><stop offset="1" stop-color="'.$ground.'" stop-opacity=".75"/></radialGradient>'
            .'<filter id="m" x="-20%" y="-20%" width="140%" height="140%">'
            .'<feTurbulence type="fractalNoise" baseFrequency="'.round(1.6 / $span, 5).'" numOctaves="2" seed="'.($seed % 997).'"/>'
            .'<feDisplacementMap in="SourceGraphic" scale="'.round($span * 0.55).'" xChannelSelector="R" yChannelSelector="G"/>'
            .'<feGaussianBlur stdDeviation="'.round($span * 0.012, 1).'"/>'
            .'</filter>'
            .'</defs>'
            .'<rect width="100%" height="100%" fill="'.$ground.'"/>'
            .'<rect x="-20%" y="-20%" width="140%" height="140%" fill="url(#b)" filter="url(#m)" opacity=".8"/>'
            .'<rect width="100%" height="100%" fill="url(#v)"/>'
            .'<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#f6f5f5" fill-opacity=".9" font-family="system-ui,-apple-system,Segoe UI,sans-serif" font-weight="700" letter-spacing=".12em" font-size="'.$size.'">'.$label.'</text>'
            .'</svg>';

        return 'data:image/svg+xml,'.rawurlencode($svg);
    }

    public static function flatDataUri(int $width, int $height, ?string $text = null): string
    {
        $label = htmlspecialchars($text !== null && $text !== '' ? $text : $width.' x '.$height, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$width.'" height="'.$height.'" viewBox="0 0 '.$width.' '.$height.'">'
            .'<rect fill="#e5e7eb" width="'.$width.'" height="'.$height.'"/>'
            .'<text fill="#9ca3af" font-family="system-ui,sans-serif" font-size="14" text-anchor="middle" x="'.($width / 2).'" y="'.($height / 2 + 5).'">'.$label.'</text>'
            .'</svg>';

        return 'data:image/svg+xml,'.rawurlencode($svg);
    }
}
