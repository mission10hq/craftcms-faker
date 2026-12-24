<?php

namespace Mission10\CraftcmsFaker\Tests;

use CraftCms\Cms\Plugin\Testing\PluginTestCase;

abstract class TestCase extends PluginTestCase
{
    protected function render(string $template): string
    {
        return trim(\CraftCms\Cms\renderString($template, escapeHtml: true));
    }
}
