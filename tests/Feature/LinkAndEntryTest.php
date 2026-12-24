<?php

namespace Mission10\CraftcmsFaker\Tests\Feature;

use CraftCms\Cms\Field\Data\LinkData;
use Mission10\CraftcmsFaker\Tests\TestCase;
use Mission10\CraftcmsFaker\variables\FakerVariable;
use ReflectionClass;

class LinkAndEntryTest extends TestCase
{
    public function test_link_answers_what_templates_ask_of_link_data(): void
    {
        $link = (new FakerVariable)->link(['url' => '/about', 'text' => 'About <us>', 'target' => '_blank']);

        $this->assertSame('/about', $link->getUrl());
        $this->assertSame('/about', (string) $link);
        $this->assertSame('About <us>', $link->getLabel());
        $this->assertSame('_blank', $link->target);
        $this->assertSame('url', $link->getType());
        $this->assertNull($link->getElement());
        $this->assertFalse($link->isEmpty());
        $this->assertSame(
            '<a href="/about" target="_blank">About &lt;us&gt;</a>',
            (string) $link->getLink(),
        );
        $this->assertSame('href="/about" target="_blank" class="btn &quot;x&quot;"', (string) $link->getLinkAttributes(['class' => 'btn "x"']));
        $this->assertSame('/about', $link->getAttributes()['href']);

        foreach (['getUrl', 'getLabel', 'getType', 'getValue', 'getElement', 'getLink', 'getAttributes', '__toString'] as $method) {
            $this->assertTrue((new ReflectionClass(LinkData::class))->hasMethod($method));
            $this->assertTrue(method_exists($link, $method), $method);
        }
    }

    public function test_link_in_twig(): void
    {
        $out = $this->render(
            "{% set l = craft.faker.link({url: '/a?b=1&c=2', text: 'Go & see'}) %}"
            .'{{ l.url }}|{{ l.label }}|{{ l.text }}|{{ l.getUrl() }}|{{ l }}|{{ l.target is null ? "none" : l.target }}|{{ l is not empty ? "full" : "empty" }}|{{ l.type }}'
        );

        $this->assertSame('/a?b=1&amp;c=2|Go &amp; see|Go &amp; see|/a?b=1&amp;c=2|/a?b=1&amp;c=2|none|full|url', $out);
        $this->assertSame('#|Learn more', $this->render('{% set l = craft.faker.link() %}{{ l.url }}|{{ l.label }}'));
        $this->assertSame('empty', $this->render("{{ craft.faker.link({url: ''}) is empty ? 'empty' : 'full' }}"));
    }

    public function test_entry_reads_attributes_with_defaults(): void
    {
        $this->assertSame(
            'Mine|fake-entry|#|2026|Hello|Mine',
            $this->render("{% set e = craft.faker.entry({title: 'Mine', body: 'Hello'}) %}{{ e.title }}|{{ e.slug }}|{{ e.url }}|{{ e.postDate|date('Y') }}|{{ e.body }}|{{ e.get().title }}"),
        );
    }

    public function test_icon_prints_and_serialises_without_icon_picker(): void
    {
        $this->assertSame('&#xe7fd|glyph|unie7fd', $this->render('{% set i = craft.faker.icon() %}{{ i|raw }}|{{ i.type }}|{{ i.glyphName }}'));

        $svg = (new FakerVariable)->icon('/icons/star.svg', type: 'svg');
        $this->assertSame('/icons/star.svg', $svg->getUrl());
        $this->assertSame('star', $svg->getSerializedValues()['label']);
        $this->assertSame('/icons/star.svg', (string) $svg->getSerializedValues()['url']);
    }
}
