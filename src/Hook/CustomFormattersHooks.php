<?php

declare(strict_types=1);

namespace Drupal\custom_formatters\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Link;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Hook implementations for custom_formatters.
 */
class CustomFormattersHooks {
  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    switch ($route_name) {
      case 'help.page.custom_formatters':
        $output = '';
        $output .= '<h3>' . $this->t('About') . '</h3>';
        $output .= '<p>' . $this->t('The Custom Formatters module allows users to easily create custom Field Formatters through an admin UI without writing a custom module. It supports multiple formatter engines: Formatter Preset, HTML+Token, PHP, and Twig.') . '</p>';
        $output .= '<h3>' . $this->t('Uses') . '</h3>';
        $output .= '<dl>';
        $output .= '<dt>' . $this->t('Formatter Preset') . '</dt>';
        $output .= '<dd>' . $this->t('Build formatters from existing field formatters with preset settings.') . '</dd>';
        $output .= '<dt>' . $this->t('HTML + Tokens') . '</dt>';
        $output .= '<dd>' . $this->t('A HTML-based editor with Token support. When the Token module is installed, a token tree browser is available for inserting tokens. Entity reference fields automatically provide tokens for the referenced entity.') . '</dd>';
        $output .= '<dt>' . $this->t('PHP') . '</dt>';
        $output .= '<dd>' . $this->t('A PHP-based editor with support for multiple fields and values. Note: this engine uses eval() and access is restricted to users with the "administer custom formatters" permission.') . '</dd>';
        $output .= '<dt>' . $this->t('Twig') . '</dt>';
        $output .= '<dd>' . $this->t('A Twig-based editor with support for multiple fields and values.') . '</dd>';
        $output .= '</dl>';
        return $output . ('<p>' . $this->t('For more information, see the <a href=":handbook">Custom Formatters handbook page</a>.', [
          ':handbook' => 'https://www.drupal.org/node/2514412',
        ]) . '</p>');

      default:
        return NULL;
    }
  }

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme(): array {
    $themes['formatter_add_list'] = [
      'variables' => [
        'content' => NULL,
      ],
      'initial preprocess' => static::class . ':preprocessFormatterAddList',
    ];
    $themes['formatter_preview'] = [
      'variables' => [
        'content' => NULL,
      ],
      'template' => 'formatter-preview',
    ];
    return $themes;
  }

  /**
   * Prepares variables for the list of available formatter types.
   *
   * Default template: formatter-add-list.html.twig.
   *
   * @param array $variables
   *   An associative array containing:
   *   - content: An array of formatter types.
   */
  public function preprocessFormatterAddList(array &$variables): void {
    $variables['types'] = [];
    if (!empty($variables['content'])) {
      foreach ($variables['content'] as $type) {
        $variables['types'][$type['id']] = [
          'type'        => $type['id'],
          'add_link'    => Link::createFromRoute($type['label'], 'custom_formatters.add', ['formatter_type' => $type['id']]),
          'description' => [
            '#markup' => $type['description'],
          ],
        ];
      }
    }
  }

}
