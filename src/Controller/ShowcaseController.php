<?php

namespace Drupal\showcase\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ShowcaseController extends ControllerBase {

  /**
   * Showcase index - list of all available pages.
   */
  public function index(): array {
    $pages = $this->getShowcasePages();
    return [
      '#theme' => 'wudo_showcase_index',
      '#pages' => $pages,
    ];
  }

  /**
   * Showcase page by name.
   */
  public function page(string $name): array {
    $template = 'wudo_showcase__' . str_replace('-', '_', $name);

    if (!isset($this->getShowcasePages()[$name])) {
      throw new NotFoundHttpException();
    }

    return [
      '#theme' => $template,
    ];
  }

  /**
   * Finds all showcase template files in the theme.
   */
  private function getShowcasePages(): array {
    $default_theme = \Drupal::config('system.theme')->get('default');
    $theme_handler = \Drupal::service('theme_handler');
    $theme_list = $theme_handler->listInfo();
    $pages = [];

    // Walk the theme inheritance chain (child first, then parents).
    $current = $default_theme;
    while ($current && isset($theme_list[$current])) {
      $theme_path = \Drupal::service('extension.list.theme')->getPath($current);
      $showcase_path = $theme_path . '/templates/showcase';

      if (is_dir($showcase_path)) {
        foreach (glob($showcase_path . '/showcase--*.html.twig') as $file) {
          $basename = basename($file, '.html.twig');
          $name = substr($basename, strlen('showcase--'));
          // Child theme wins — don't overwrite if already set.
          if (!isset($pages[$name])) {
            $pages[$name] = [
              'name' => $name,
              'label' => ucwords(str_replace('-', ' ', $name)),
              'url' => '/showcase/' . $name,
            ];
          }
        }
      }

      $current = $theme_list[$current]->base_theme ?? NULL;
    }

    return $pages;
  }

}
