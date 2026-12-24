# Release Notes for Faker

## 6.1.1 - 2026-12-24

- The Craft 6 version now lives in the main `craftcms-faker` repository, on the `release/6.x` branch. A site that used `craftcms-faker-craft6` changes that address in its `composer.json`, then updates. Nothing else is different.

## 6.1.0 - 2026-12-23

6.0.0 was the first port of the Craft 5 plugin to Craft 6. This release makes it work properly.

An upgrading site has to do nothing. Its saved settings, including `source: $FAKER_IMG_SRC`, are still read. If your site saved `unsplash`, Faker now uses `gradient`. Run `composer install` (or `php artisan craft:setup:publish`) once so the demo videos are copied to `public/vendor/mission10/craftcms-faker/video/`.

### Added
- A `gradient` image source: marbled brand-palette images with the size printed on them, built in the page with no request. It is now the default, so the default needs no internet.
- `local` is in the settings dropdown.
- Demo videos are hosted by the plugin and published to `public/vendor`, two small generated clips (about 190KB in all).
- Assets answer `transform()`, `getWidth(transform)`, `getHeight(transform)` and `getUrl(transform)`, so images render at the size a template asks for. `getSrcset()` takes `"320w"` and `"2x"` sizes.
- Links behave like the native link value: `label`, `type`, `element`, `title`, `class`, `rel`, `getLink()`, `getAttributes()` and `getLabel()`.
- Collections can be looped over and filtered directly, and have `last()`, `exists()`, `isEmpty()`, `isNotEmpty()`, `with()`, `andWith()` and `eagerly()`. Assets, entries and icons answer the same calls.
- `entry.title`, `entry.slug` and so on work without calling `get()`.
- Donkey Tail takes an `image`, as the README always said.
- Tests, run with `composer test`.

### Changed
- `craft.faker.navigation()` returns an Illuminate collection of arrays with exactly the keys `title`, `url`, `newWindow`, `displayAsButton`, `screenDisplay`, `embedCode`, `cta` and `children`, and is the same every time. The keys `active`, `customAttributes` and `hasDescendants` are gone, and `children` is always present. `true` gives each item three children, or pass a number.
- The default image source is `gradient`, not `picsum`. A blank or unknown source uses it too.
- Gradient and local assets report the `svg` extension and `image/svg+xml`, Picsum assets `jpg`.
- `link.target` is `null` when unset (it was `false`).
- The default `postDate` of a fake entry is 1 January 2026.
- Plugin icon moved to `resources/icon.svg`.

### Fixed
- The placeholder source printed no size, because `"?text=" . $text ?? ...` joined before it defaulted. It now prints `300 x 100`.
- `dummyImage` was allowed in the list but checked as `dummyimage`, so it fell through to Picsum.
- The default `postDate` of a fake entry was `date('now')`, which is not a date.
- A video asset reported `image/png` and `fake-image.png`.
- Icons called Icon Picker classes that are not installed, and failed when printed as SVG, or when `getUrl()`, `getPath()`, `getInline()` or `getRemoteSet()` was called. `getPath()`, `getInline()` and `getRemoteSet()` are removed.
- Navigation used `$children` as both the option and the list.

### Removed
- The `unsplash` source: `source.unsplash.com` returns an error and Unsplash has no keyless replacement. The `query` asset attribute went with it; `id` now picks a Picsum image.
- Demo videos loaded from a personal GitHub account, and the unused 71MB `dark.mp4` that shipped with every install.

## 6.0.0 - 2026-12-17

- Initial port to Craft CMS 6.
