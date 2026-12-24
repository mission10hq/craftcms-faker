<?php

namespace Mission10\CraftcmsFaker;

use CraftCms\Cms\Cp\SelectOptions;
use CraftCms\Cms\Plugin\Plugin;
use CraftCms\Cms\Plugin\PluginSettings;
use CraftCms\Cms\Twig\Variables\CraftVariable;
use CraftCms\Cms\Ui\Controls\Combobox;
use CraftCms\Cms\Ui\Nodes\Field;
use CraftCms\Cms\Ui\Ui;
use CraftCms\Cms\Ui\UiContext;
use Mission10\CraftcmsFaker\models\cms\Settings;
use Mission10\CraftcmsFaker\variables\FakerVariable;

use function CraftCms\Cms\t;

class Faker extends Plugin
{
    public bool $hasCpSettings = true;

    protected array $publishables = [
        __DIR__.'/../resources/video' => 'video',
    ];

    public function boot(): void
    {
        $variable = new FakerVariable;

        CraftVariable::macro('faker', fn () => $variable);
    }

    protected static function createSettings(): ?PluginSettings
    {
        return new Settings;
    }

    public function settingsUi(UiContext $context = new UiContext): ?Ui
    {
        return Ui::make([
            Field::make(t('Image Source', category: 'faker'), Combobox::make('source')
                ->options([
                    ['label' => t('Gradient (offline)', category: 'faker'), 'value' => 'gradient'],
                    ['label' => t('Local grey (offline)', category: 'faker'), 'value' => 'local'],
                    ['label' => t('Picsum photos (needs internet)', category: 'faker'), 'value' => 'picsum'],
                    ['label' => t('Dummyimage (needs internet)', category: 'faker'), 'value' => 'placeholder'],
                    ...SelectOptions::getEnvOptions(),
                ])
                ->showAllOnEmpty())
                ->instructions(t('Blank or unknown values use Gradient. This can be set to an environment variable.', category: 'faker')),
        ]);
    }
}
