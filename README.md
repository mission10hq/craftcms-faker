# Craft CMS Faker

Faker gives Twig templates fake, Craft-like values, so you can build and review templates before any content exists. Everything is read as `craft.faker.*`.

## Requirements

Craft CMS 6.0.0-beta.6 or later and PHP 8.5 or later.

## Versions

| Craft | Plugin | Constraint | Branch |
| ----- | ------ | ---------- | ------ |
| 6     | 6.x    | `^6.1`     | `release/6.x` |
| 4, 5  | 1.x    | `^1.0`     | `master` |

## Installation

```
composer require mission10/craftcms-faker
php craft plugin:install faker
```

## Settings

Settings, Plugins, Faker sets the default image source. It can be an environment variable, for example `$FAKER_IMG_SRC`. A blank or unknown value uses `gradient`.

| Source | Needs internet | Result |
|---|---|---|
| `gradient` (default) | No | Marbled brand-palette image with the size printed on it |
| `local` | No | Flat grey image with the size printed on it |
| `picsum` | Yes | Random photo from [Lorem Picsum](https://picsum.photos) |
| `placeholder` | Yes | Grey image from [dummyimage.com](https://dummyimage.com) with the size printed on it |

`unsplash` was retired because `source.unsplash.com` no longer works. A site that still has it saved gets `gradient`.

The demo videos (`kind: "video"`) ship inside the plugin and are published to `public/vendor/mission10/craftcms-faker/video/` when the plugin is installed or enabled, and by `craft:setup:publish`. No internet is needed.

## Usage

### Entry

Designed to fake a CMS entry, the Entry model accepts any attributes and returns them as `entry.handle`. `get()` still returns them as an object.

If not provided, the model automatically assigns default values for `title`, `url`, `slug`, and `postDate` (always 1 January 2026, so output does not change from day to day).

```twig
{% set entry = craft.faker.entry({
    title: "My entry",
    myCustomField: "My custom field value"
}) %}

{{ entry.title }}
{{ entry.myCustomField }}
```

### Collection

A Collection wraps an array and reads like a Craft 6 element query or element collection: it can be looped over directly, filtered, counted, tested with `is not empty`, and asked for `all()`, `one()` and `first()`.

```twig
{% set items = craft.faker.collection([
    "my first item",
    "my second item",
    "my third item"
]) %}

{% for item in items %}{{ item }}{% endfor %}
```

#### Methods

| Method | Description |
|---|---|
| `all()` | Returns the underlying array of items |
| `one()`, `first()` | Returns the first item, or `null` when empty |
| `last()` | Returns the last item |
| `nth(n)` | Returns the item at index `n`, or `null` |
| `exists()`, `isEmpty()`, `isNotEmpty()` | Whether there are items |
| `with()`, `andWith()`, `eagerly()` | Do nothing and return the Collection, so eager-loading calls do not fail |
| `limit(n)` | Returns a new Collection with only the first `n` items |
| `offset(n)` | Returns a new Collection skipping the first `n` items |
| `count()` | Returns the number of items |
| `add(item)` | Appends an item (or array of items) and returns the Collection |

```twig
{% for item in items.limit(2).all() %}
    {{ item }}
{% endfor %}

{{ items.count() }}
{{ items.first() }}
```

### Asset

Designed to mimic an asset from Craft's asset volumes. Supports both images and videos.

#### Attributes

| Attribute | Default | Description |
|---|---|---|
| `url` | Auto-generated from source | The asset URL |
| `title` | `"Default asset title"` | The asset title |
| `alt` | Same as title | Alt text |
| `kind` | `"image"` | `"image"` or `"video"` |
| `source` | Plugin setting | Image source provider |
| `width` | `200` | Width in pixels |
| `height` | `200` | Height in pixels |
| `id` | — | Picsum image ID (digits only) |
| `text` | — | Text printed on the image (all sources except Picsum) |
| `customFields` | `[]` | Key-value pairs accessible as properties |

#### Image Sources

The default source comes from the plugin settings (see Settings above). Override it per asset with the `source` attribute: `gradient`, `local`, `picsum` or `placeholder`.

#### Video Support

Set `kind` to `"video"` to get a fake video asset. When no `url` is provided, a sample video URL is generated automatically.

```twig
{% set video = craft.faker.asset({
    kind: "video"
}) %}

<video src="{{ video.url }}"></video>
```

#### Methods

It reads like a Craft asset (`url`, `title`, `alt`, `kind`, `extension`, `mimeType`, `filename`, `width`, `height`, `dimensions`) and like the query an assets field returns (`one()`, `all()`, `count()`, `exists()`, `with()`).

| Method | Description |
|---|---|
| `getUrl(transform)` | The URL at the transform's size. An explicit `url` attribute is returned as it is |
| `getWidth(transform)`, `getHeight(transform)` | The size after a transform: both given, one given (the other follows the aspect ratio), or `mode: "fit"` |
| `transform(transform)` | An object with `url`, `mimeType`, `filename`, `width` and `height`, like Craft's `Asset::transform()` |
| `getSrcset(sizes, transform)` | A `srcset` for widths such as `["320w", "640w"]` or multipliers such as `["1x", "2x"]` |
| `setTransform(transform)` | Changes the size the asset reports and renders at; returns the asset |

Gradient and local assets report `svg` as their extension, and Picsum assets `jpg`.

#### Custom Fields

Pass a `customFields` hash to add arbitrary properties to the asset, accessible via standard Twig property syntax:

```twig
{% set image = craft.faker.asset({
    title: "Hero image",
    customFields: {
        caption: "Photo by Example",
        photographer: "Jane Doe"
    }
}) %}

{{ image.caption }}
{{ image.photographer }}
```

#### Examples

```twig
{# Auto-generated image from default source #}
{% set image = craft.faker.asset() %}

{# Custom URL and attributes #}
{% set image = craft.faker.asset({
    url: "my-image-url",
    title: "Fake image",
    alt: "My fake image",
    kind: "image"
}) %}

{# Placeholder source with custom dimensions #}
{% set image = craft.faker.asset({
    source: "placeholder",
    width: 1080,
    height: 720
}) %}

{# Using setTransform and getSrcset #}
{% set image = craft.faker.asset({ width: 800, height: 600 }) %}
<img src="{{ image.getUrl({ width: 400 }) }}" srcset="{{ image.getSrcset(['400w', '800w']) }}">
```

### Link

Mimics the native link field value (`CraftCms\Cms\Field\Data\LinkData`).

#### Attributes

| Attribute | Default | Description |
|---|---|---|
| `url` | `"#"` | The link URL |
| `text` or `label` | `"Learn more"` | The link text |
| `target` | `null` | Target attribute (e.g., `"_blank"`) |
| `type` | `"url"` | The link type |
| `element` | `null` | A fake entry or asset the link points at |
| `urlSuffix`, `title`, `class`, `id`, `rel`, `ariaLabel`, `download` | `null` / `false` | As on the native link field |

`url`, `label`, `text`, `target`, `type`, `element`, `getUrl()`, `getLabel()`, `getLink()` (a ready anchor tag, escaped), `getAttributes()` and printing the link (`{{ link }}` gives the URL) all work. `link is empty` is true only when the URL is blank. `getLinkAttributes(extraAttributes)` returns `href` and `target` as an attribute string for use inside your own `<a>`.

```twig
{% set link = craft.faker.link({
    url: "/about",
    text: "About Us",
    target: "_blank"
}) %}

{{ link.getLink() }}

<a {{ link.getLinkAttributes({ class: "btn", "data-track": "cta" }) }}>{{ link.label }}</a>
```

### Icon

Designed to mimic the [Icon Picker](https://verbb.io/craft-plugins/icon-picker/features) field type. Supports glyph, sprite, CSS, and SVG icon types.

#### Parameters

The `icon()` method accepts individual parameters:

```twig
craft.faker.icon(icon, sprite, glyphId, glyphName, iconSet, type, css, width, height)
```

| Parameter | Default | Description |
|---|---|---|
| `icon` | `null` | SVG icon path |
| `sprite` | `null` | Sprite reference |
| `glyphId` | `"59389"` | Glyph decimal ID |
| `glyphName` | `"unie7fd"` | Glyph name |
| `iconSet` | `"MaterialIconsSharp"` | Icon set name |
| `type` | `"glyph"` | One of: `glyph`, `sprite`, `css`, `svg` |
| `css` | `null` | CSS class name |
| `width` | `null` | Icon width |
| `height` | `null` | Icon height |

#### Examples

```twig
{# Default glyph icon #}
{% set icon = craft.faker.icon() %}
{{ icon.glyphName }}
{{ icon.getGlyph() }}

{# Sprite icon #}
{% set icon = craft.faker.icon(null, "my-sprite", null, null, null, "sprite") %}

{# CSS icon #}
{% set icon = craft.faker.icon(null, null, null, null, "FontAwesome", "css", "fa-home") %}
```

### Super Table

Designed to mimic [Super Table](https://verbb.io/craft-plugins/super-table/features). Identical to using a Collection — pass in an array of row objects.

```twig
{% set table = craft.faker.superTable([
    {
        myColumnName: "my first row data",
        mySecondColumnName: "my second column data",
    },
    {
        myColumnName: "my second row data",
        mySecondColumnName: "my second column data",
    },
]) %}

{% for row in table.all() %}
    {{ row.myColumnName }}
{% endfor %}
```

### Donkey Tail

Designed to replicate [Donkey Tail](https://simplygoodwork.com/blog/donkeytail-use-cases-for-craft-cms). Extends Asset, adding pin support for hotspots on images.

#### Attributes

| Attribute | Default | Description |
|---|---|---|
| `image` | — | A fake asset to use as the canvas |
| `url`, `width`, `height`, `source` | As for an asset | Used when no `image` is given |
| `pins` | `[]` | Array of pin objects with `x`, `y`, and `element` |

```twig
{% set hotspot = craft.faker.donkeytail({
    image: craft.faker.asset(),
    pins: [
        {
            x: 10,
            y: 10,
            element: craft.faker.entry()
        }
    ]
}) %}
```

### Navigation

Fakes the launchpad's menu. `navigation(totalItems, children)` returns an Illuminate collection of plain arrays, the same every time. It also answers `all()`, `one()`, `with()` and `level(n)`, for templates written for Craft 5.

Each item has exactly these keys: `title`, `url`, `newWindow` (`false`), `displayAsButton` (`false`), `screenDisplay` (`"desktopMobile"`), `embedCode` (`null`), `cta` (`null`) and `children` (a list of the same, empty when none). Items are "Page 1" with `#page-1`; children are "Child 1" with `#child-1`.

Pass `true` as the second parameter to give each item three children, or a number for that many.

```twig
{% for item in craft.faker.navigation(4, true) %}
    <a href="{{ item.url }}">{{ item.title }}</a>
    {% for child in item.children %}
        <a href="{{ child.url }}">{{ child.title }}</a>
    {% endfor %}
{% endfor %}
```

## Composing Models

All fake models are composable — you can nest them inside each other:

```twig
{# A collection of assets #}
{% set gallery = craft.faker.collection([
    craft.faker.asset(),
    craft.faker.asset(),
    craft.faker.asset()
]) %}

{# Assets inside a Super Table #}
{% set table = craft.faker.superTable([
    { image: craft.faker.asset() },
    { image: craft.faker.asset() }
]) %}

{# Entries and assets inside a Donkey Tail field #}
{% set hotspot = craft.faker.donkeytail({
    image: craft.faker.asset(),
    pins: [
        { x: 10, y: 10, element: craft.faker.entry() }
    ]
}) %}
```

## Demo videos

`resources/video/light.mp4` and `dark.mp4` are generated, not filmed, so they carry no licence. To remake one:

```
ffmpeg -f lavfi -i color=c=black:s=960x540:r=25:d=6 -vf "format=gbrp,geq=r='2+106*V':g='0+77*V':b='6+186*V',format=yuv420p" -c:v libx264 -crf 30 -an -movflags +faststart dark.mp4
```

where `V` is `(0.5+0.22*sin(X/150+2*PI*T/6)+0.18*sin(Y/110-2*PI*T/6+X/320)+0.10*sin((X+Y)/200+4*PI*T/6))`, written out in each channel. The animation repeats exactly every six seconds.

## Tests

```
composer install
composer test
```
