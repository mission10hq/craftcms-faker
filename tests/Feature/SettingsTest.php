<?php

namespace Mission10\CraftcmsFaker\Tests\Feature;

use CraftCms\Cms\Plugin\PluginSettingsUi;
use Mission10\CraftcmsFaker\Faker;
use Mission10\CraftcmsFaker\models\cms\Settings;
use Mission10\CraftcmsFaker\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class SettingsTest extends TestCase
{
    public static function sources(): array
    {
        return [
            'default' => [null, 'gradient'],
            'blank' => ['', 'gradient'],
            'unknown' => ['nonsense', 'gradient'],
            'retired unsplash' => ['unsplash', 'gradient'],
            'gradient' => ['gradient', 'gradient'],
            'local' => ['local', 'local'],
            'picsum' => ['picsum', 'picsum'],
            'placeholder' => ['placeholder', 'placeholder'],
            'old spelling' => ['dummyImage', 'placeholder'],
        ];
    }

    #[DataProvider('sources')]
    public function test_source_falls_back_to_the_offline_default(?string $saved, string $expected): void
    {
        $settings = new Settings;
        $settings->source = $saved;

        $this->assertSame($expected, $settings->getSource());
    }

    public function test_source_can_be_an_environment_variable(): void
    {
        putenv('FAKER_IMG_SRC=placeholder');
        $settings = new Settings;
        $settings->source = '$FAKER_IMG_SRC';
        $this->assertSame('placeholder', $settings->getSource());

        putenv('FAKER_IMG_SRC');
        $this->assertSame('gradient', $settings->getSource(), 'an unset variable falls back');
    }

    public function test_plugin_keeps_its_upgrade_identity(): void
    {
        $plugin = Faker::getInstance();

        $this->assertSame('faker', $plugin->handle);
        $this->assertSame('mission10/craftcms-faker', $plugin->packageName);
        $this->assertSame(['source' => 'gradient'], $plugin->getSettings()->configData());
        $this->assertTrue($plugin->hasCpSettings);
    }

    public function test_settings_screen_offers_every_source(): void
    {
        $payload = json_encode(app(PluginSettingsUi::class)->render(Faker::getInstance()));

        foreach (Settings::SOURCES as $source) {
            $this->assertStringContainsString('"value":"'.$source.'"', $payload);
        }
        $this->assertStringNotContainsString('unsplash', $payload);
    }

    public function test_hosted_videos_are_small_and_published(): void
    {
        $dir = dirname(__DIR__, 2).'/resources/video';
        $size = array_sum(array_map('filesize', glob($dir.'/*.mp4')));

        $this->assertCount(2, glob($dir.'/*.mp4'));
        $this->assertLessThan(2 * 1024 * 1024, $size);
        $this->assertFileExists(public_path('vendor/mission10/craftcms-faker/video/light.mp4'));
        $this->assertFileExists(public_path('vendor/mission10/craftcms-faker/video/dark.mp4'));
    }
}
