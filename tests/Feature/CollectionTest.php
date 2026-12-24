<?php

namespace Mission10\CraftcmsFaker\Tests\Feature;

use Illuminate\Support\Collection as IlluminateCollection;
use Mission10\CraftcmsFaker\Tests\TestCase;
use Mission10\CraftcmsFaker\variables\FakerVariable;

class CollectionTest extends TestCase
{
    public function test_collection_reads_as_a_query_and_as_a_collection(): void
    {
        $c = (new FakerVariable)->collection(['a', 'b', 'c']);

        $this->assertInstanceOf(\Traversable::class, $c);
        $this->assertSame(['a', 'b', 'c'], iterator_to_array($c));
        $this->assertSame(['a', 'b', 'c'], $c->all());
        $this->assertSame('a', $c->one());
        $this->assertSame('a', $c->first());
        $this->assertSame('c', $c->last());
        $this->assertSame('b', $c->nth(1));
        $this->assertNull($c->nth(9));
        $this->assertSame(3, count($c));
        $this->assertTrue($c->exists());
        $this->assertTrue($c->isNotEmpty());
        $this->assertSame($c, $c->with(['x'])->eagerly()->andWith('y'));
        $this->assertSame(['b', 'c'], $c->offset(1)->all());
        $this->assertSame(['a'], $c->limit(1)->all());
        $this->assertSame('b', $c[1]);

        $empty = (new FakerVariable)->collection([]);
        $this->assertNull($empty->one());
        $this->assertFalse($empty->exists());
        $this->assertTrue($empty->isEmpty());
    }

    public function test_templates_can_loop_over_and_filter_a_collection_directly(): void
    {
        $this->assertSame('1-2-3-', $this->render('{% for x in craft.faker.collection([1, 2, 3]) %}{{ x }}-{% endfor %}'));
        $this->assertSame('2-3-', $this->render('{% for x in craft.faker.collection([1, 2, 3])|filter(x => x > 1) %}{{ x }}-{% endfor %}'));
        $this->assertSame('1-2-', $this->render('{% for x in craft.faker.collection([1, 2, 3]).all()|slice(0, 2) %}{{ x }}-{% endfor %}'));
        $this->assertSame('3|full|1', $this->render("{% set c = craft.faker.collection([1, 2, 3]) %}{{ c|length }}|{{ c is not empty ? 'full' : 'empty' }}|{{ c.one() }}"));
        $this->assertSame('empty', $this->render("{{ craft.faker.collection([]) is empty ? 'empty' : 'full' }}"));
        $this->assertSame('a1,b2,', $this->render("{% for r in craft.faker.supertable([{k: 'a', v: 1}, {k: 'b', v: 2}]) %}{{ r.k }}{{ r.v }},{% endfor %}"));
    }

    public function test_navigation_has_exactly_the_launchpad_shape(): void
    {
        $nav = (new FakerVariable)->navigation(3, true);
        $keys = ['title', 'url', 'newWindow', 'displayAsButton', 'screenDisplay', 'embedCode', 'cta', 'children'];

        $this->assertInstanceOf(IlluminateCollection::class, $nav);
        $this->assertCount(3, $nav);
        $this->assertCount(3, $nav->all());

        foreach ($nav as $item) {
            $this->assertEqualsCanonicalizing($keys, array_keys($item));
            $this->assertIsString($item['title']);
            $this->assertIsString($item['url']);
            $this->assertFalse($item['newWindow']);
            $this->assertFalse($item['displayAsButton']);
            $this->assertSame('desktopMobile', $item['screenDisplay']);
            $this->assertNull($item['embedCode']);
            $this->assertNull($item['cta']);
            $this->assertCount(3, $item['children']);

            foreach ($item['children'] as $child) {
                $this->assertEqualsCanonicalizing($keys, array_keys($child));
                $this->assertSame([], $child['children']);
            }
        }
    }

    public function test_navigation_is_deterministic_and_children_are_optional(): void
    {
        $faker = new FakerVariable;

        $this->assertSame($faker->navigation(4, true)->all(), $faker->navigation(4, true)->all());
        $this->assertSame([], $faker->navigation(2)->first()['children']);
        $this->assertSame([], $faker->navigation(2, false)->first()['children']);
        $this->assertCount(5, $faker->navigation(1, 5)->first()['children']);
        $this->assertCount(0, $faker->navigation(0));
    }

    public function test_navigation_old_chained_calls_still_work(): void
    {
        $nav = (new FakerVariable)->navigation(3, 2);

        $this->assertSame('Page 1', $nav->one()['title']);
        $this->assertCount(3, $nav->with(['element', 'cta'])->all());
        $this->assertCount(3, $nav->level(1)->all());
        $this->assertCount(6, $nav->level(2)->all());
        $this->assertTrue($nav->exists());
    }

    public function test_navigation_in_twig(): void
    {
        $this->assertSame(
            'Page 1:#page-1:desktopMobile:2;Page 2:#page-2:desktopMobile:2;',
            $this->render("{% for n in craft.faker.navigation(2, true).level(1).with(['element']).all() %}{{ n.title }}:{{ n.url }}:{{ n.screenDisplay }}:{{ n.children|length - 1 }};{% endfor %}"),
        );
        $this->assertSame('Child 1,Child 2,Child 3,', $this->render('{% for c in craft.faker.navigation(1, true).first().children %}{{ c.title }},{% endfor %}'));
        $this->assertSame('2|full', $this->render("{% set n = craft.faker.navigation(2) %}{{ n|length }}|{{ n is not empty ? 'full' : 'empty' }}"));
        $this->assertSame('Page 2,', $this->render("{% for n in craft.faker.navigation(2)|filter(n => n.title == 'Page 2') %}{{ n.title }},{% endfor %}"));
    }
}
