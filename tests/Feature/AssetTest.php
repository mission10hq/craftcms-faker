<?php

namespace Mission10\CraftcmsFaker\Tests\Feature;

use Mission10\CraftcmsFaker\Faker;
use Mission10\CraftcmsFaker\Tests\TestCase;
use Mission10\CraftcmsFaker\variables\FakerVariable;

class AssetTest extends TestCase
{
    private function faker(): FakerVariable
    {
        return new FakerVariable;
    }

    private function svg(string $uri): string
    {
        $this->assertStringStartsWith('data:image/svg+xml,', $uri);

        return rawurldecode(substr($uri, strlen('data:image/svg+xml,')));
    }

    public function test_default_image_needs_no_internet_and_prints_its_size(): void
    {
        $asset = $this->faker()->asset(['width' => 640, 'height' => 360]);

        $this->assertStringContainsString('640 × 360', $this->svg($asset->getUrl()));
        $this->assertSame('svg', $asset->getExtension());
        $this->assertSame('image/svg+xml', $asset->getMimeType());
    }

    public function test_gradient_escapes_its_text(): void
    {
        $svg = $this->svg($this->faker()->asset(['text' => '<script>"x"</script>'])->getUrl());

        $this->assertStringNotContainsString('<script>', $svg);
        $this->assertNotFalse(simplexml_load_string($svg));
    }

    public function test_local_source_is_a_data_uri_with_the_size(): void
    {
        $asset = $this->faker()->asset(['source' => 'local', 'width' => 300, 'height' => 100]);

        $this->assertStringContainsString('300 x 100', $this->svg($asset->getUrl()));
    }

    public function test_placeholder_source_always_shows_its_size(): void
    {
        $asset = $this->faker()->asset(['source' => 'placeholder', 'width' => 300, 'height' => 100]);
        $this->assertSame('https://dummyimage.com/300x100/bdbdbd/f5f5f5?text=300%20x%20100', $asset->getUrl());
        $this->assertSame('png', $asset->getExtension());

        $custom = $this->faker()->asset(['source' => 'placeholder', 'text' => 'Hello there']);
        $this->assertStringEndsWith('?text=Hello%20there', $custom->getUrl());
    }

    public function test_unsplash_is_never_requested(): void
    {
        $asset = $this->faker()->asset(['source' => 'unsplash', 'width' => 300, 'height' => 100]);

        $this->assertStringNotContainsString('unsplash', $asset->getUrl());
        $this->assertStringContainsString('300 × 100', $this->svg($asset->getUrl()));
    }

    public function test_saved_setting_is_used_when_no_source_is_passed(): void
    {
        Faker::getInstance()->getSettings()->source = 'picsum';

        $this->assertSame('https://picsum.photos/200/200', $this->faker()->asset()->getUrl());
        $this->assertSame('https://picsum.photos/id/10/50/60', $this->faker()->asset(['id' => 10, 'width' => 50, 'height' => 60])->getUrl());
    }

    public function test_dimensions_follow_a_transform(): void
    {
        $asset = $this->faker()->asset(['width' => 1600, 'height' => 800]);

        $this->assertSame([1600, 800], [$asset->getWidth(), $asset->getHeight()]);
        $this->assertSame([640, 480], [$asset->getWidth(['width' => 640, 'height' => 480]), $asset->getHeight(['width' => 640, 'height' => 480])]);
        $this->assertSame(400, $asset->getHeight(['width' => 800]));
        $this->assertSame(600, $asset->getWidth(['height' => 300]));
        $this->assertSame([320, 160], [$asset->getWidth(['width' => 320, 'height' => 320, 'mode' => 'fit']), $asset->getHeight(['width' => 320, 'height' => 320, 'mode' => 'fit'])]);
        $this->assertStringContainsString('640 × 480', $this->svg($asset->getUrl(['width' => 640, 'height' => 480])));

        $result = $asset->transform(['width' => 800]);
        $this->assertSame([800, 400], [$result->width, $result->height]);
        $this->assertStringContainsString('800 × 400', $this->svg($result->url));
    }

    public function test_it_reads_like_an_asset_and_like_a_query(): void
    {
        $asset = $this->faker()->asset(['title' => 'Hero', 'alt' => 'A hero', 'customFields' => ['caption' => 'Nice']]);

        $this->assertSame('Hero', $asset->getTitle());
        $this->assertSame('A hero', $asset->getAlt());
        $this->assertSame('image', $asset->getKind());
        $this->assertSame($asset, $asset->one());
        $this->assertSame([$asset], $asset->all());
        $this->assertCount(1, $asset);
        $this->assertTrue($asset->exists());

        $this->assertSame('Hero|A hero|image|svg|Nice|200 × 200', $this->render(
            "{% set a = craft.faker.asset({title: 'Hero', alt: 'A hero', customFields: {caption: 'Nice'}}) %}"
            .'{{ a.title }}|{{ a.alt }}|{{ a.kind }}|{{ a.extension }}|{{ a.caption }}|{{ a.dimensions }}'
        ));
        $this->assertSame('1', $this->render('{{ craft.faker.asset().one().all()|length }}'));
    }

    public function test_video_assets_are_hosted_by_the_plugin(): void
    {
        $asset = $this->faker()->asset(['kind' => 'video']);

        $this->assertMatchesRegularExpression('#/vendor/mission10/craftcms-faker/video/(light|dark)\.mp4$#', $asset->getUrl());
        $this->assertStringNotContainsString('github', $asset->getUrl());
        $this->assertSame('video/mp4', $asset->getMimeType());
        $this->assertSame('mp4', $asset->getExtension());
        $this->assertSame('fake-video.mp4', $asset->getFilename());
    }

    public function test_srcset_builds_a_url_per_size(): void
    {
        $asset = $this->faker()->asset(['source' => 'picsum', 'width' => 1000, 'height' => 500]);

        $this->assertSame(
            'https://picsum.photos/320/160 320w, https://picsum.photos/640/320 640w',
            $asset->getSrcset(['320w', 640], ['width' => 1000, 'height' => 500]),
        );
        $this->assertSame('https://picsum.photos/200/100, https://picsum.photos/400/200 2x', $asset->getSrcset(['1x', '2x'], ['width' => 200, 'height' => 100]));
        $this->assertFalse($asset->getSrcset([]));
    }

    public function test_donkeytail_wraps_an_image_and_pins(): void
    {
        $image = $this->faker()->asset(['width' => 800, 'height' => 400]);
        $tail = $this->faker()->donkeytail(['image' => $image, 'pins' => [['x' => 10, 'y' => 20, 'element' => $this->faker()->entry()]]]);

        $this->assertSame($image, $tail->getCanvas());
        $this->assertSame(800, $tail->getWidth());
        $this->assertSame($image->getUrl(), $tail->getUrl());
        $this->assertSame(10, $tail->getPins()[0]['x']);
    }
}
