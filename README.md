# Showcase

A Drupal module for previewing theme components and patterns.

## How it works

The module scans the default theme (and its parent themes) for template files matching `showcase--*.html.twig` inside `templates/showcase/` and exposes them as pages.

- `/showcase` — index page listing all available showcase pages
- `/showcase/{name}` — individual showcase page (e.g. `/showcase/product-page`)

## Adding showcase pages

Create Twig templates in your theme:

```
your_theme/
  templates/
    showcase/
      showcase--buttons.html.twig
      showcase--forms.html.twig
      showcase--product-page.html.twig
```

Each file becomes a showcase page automatically after a cache rebuild.

## Installation

Add the repository to your Drupal project's `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/gints-erglis/showcase"
    }
  ]
}
```

Then:

```bash
composer require gints-erglis/showcase
drush en showcase
drush cr
```

## Requirements

- Drupal 10 or 11
