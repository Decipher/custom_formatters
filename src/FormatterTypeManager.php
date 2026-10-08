<?php

declare(strict_types=1);

/**
 * @file
 * Plugin manager for formatter type plugins.
 */

namespace Drupal\custom_formatters;

use Drupal\Component\Plugin\Attribute\Plugin;
use Drupal\Core\Cache\CacheBackendInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Plugin\DefaultPluginManager;
use Drupal\custom_formatters\Attribute\FormatterType as FormatterTypeAttribute;

/**
 * Manages formatter type plugin definitions.
 */
class FormatterTypeManager extends DefaultPluginManager {

  /**
   * An array of engine options.
   *
   * @var array
   */
  protected $options;

  /**
   * {@inheritdoc}
   */
  public function __construct(\Traversable $namespaces, CacheBackendInterface $cache_backend, ModuleHandlerInterface $module_handler) {
    // Attribute discovery exists since Drupal 10.2; older cores take the
    // annotation class as the fifth argument.
    if (class_exists(Plugin::class)) {
      parent::__construct('Plugin/CustomFormatters/FormatterType', $namespaces, $module_handler, NULL, FormatterTypeAttribute::class, '\Drupal\custom_formatters\Annotation\FormatterType');
    }
    else {
      parent::__construct('Plugin/CustomFormatters/FormatterType', $namespaces, $module_handler, NULL, '\Drupal\custom_formatters\Annotation\FormatterType');
    }
    // @todo Add alter hook here?
    $this->setCacheBackend($cache_backend, 'custom_formatters_formatter_type_plugins');
  }

}
