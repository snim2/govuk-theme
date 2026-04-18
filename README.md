# GOV.UK Design System WordPress theme

A WordPress theme built by [dxw](https://dxw.com) that implements the [GOV.UK Design System](https://design-system.service.gov.uk/), via [GOV.UK Frontend](https://github.com/alphagov/govuk-frontend).

Currently, the theme applies v6 of GOV.UK Frontend.

## Try it in WordPress Playground

[![Open in WordPress Playground](https://img.shields.io/badge/Open%20in-WordPress%20Playground-3858e9?logo=wordpress&logoColor=white)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/snim2/govuk-theme/main/blueprint.json)

## Running the theme locally via WordPress Playground

A local `blueprint.json` file needs to be slightly different to the one we use for `playground.wordpress.net`.

To run this theme locally via Playground, add the JSON below to a file called `blueprint-local.json`:

```json
{
    "$schema": "https://playground.wordpress.net/blueprint-schema.json",
    "landingPage": "/",
    "login": true,
    "plugins": ["advanced-custom-fields"],
    "preferredVersions": {
        "php": "8.3",
        "wp": "latest"
    },
    "steps": [
        {
            "step": "activateTheme",
            "themeFolderName": "govuk-theme"
        }
    ]
}
```

then run:

```sh
npx @wp-playground/cli server --mount=./:/wordpress/wp-content/themes/govuk-theme --blueprint=./blueprint-local.json
```

## Developing the theme

Install the dependencies:

```
npm install
composer install
```

Compile the assets:

```
npm run build
```

Run the tests:

```
vendor/bin/kahlan spec
```

Run the linter:

```
vendor/bin/php-cs-fixer fix
```

## Extending the theme

This is intended to be used as a parent theme, which is then extended/re-skinned via a child theme.

You can use the `govuk_theme_class` filter to help with this. It is applied to all `govuk-` prefixed classes, so you can use this to either append a custom class to specific instances where those classes are applied, append a custom class to all instances, or replace those classes completely.

You can also replace any of the individual template components, up to and including the overall layout template, in the child theme as required.

Note that the GDS Transport theme is only licensed for use on gov.uk domains, so if you're developing a theme for use elsewhere, you'll need to replace it with a suitable alternative.
