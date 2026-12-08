<?php

declare(strict_types=1);

/**
 * @file
 * Defines the FormatterExtras attribute object for formatter extras plugins.
 */

namespace Drupal\custom_formatters\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;

/**
 * Defines a formatter extras attribute object.
 *
 * @see \Drupal\custom_formatters\Annotation\FormatterExtras
 * @see \Drupal\custom_formatters\FormatterExtrasManager
 * @see plugin_api
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class FormatterExtras extends Plugin {

  /**
   * The dependencies declared on the plugin, keyed by type.
   *
   * Core keeps its own dependencies on the attribute from Drupal 11.3, and
   * replaces them when it reads the plugin class. These are kept apart, so
   * they survive on every core.
   */
  private readonly ?array $declaredDependencies;

  /**
   * Constructs a FormatterExtras attribute.
   *
   * @param string $id
   *   The formatter extra plugin ID.
   * @param string $label
   *   The formatter extra plugin label.
   * @param string|null $description
   *   (optional) A description of the formatter extra.
   * @param bool $optional
   *   (optional) A boolean flag determining if the extra is optional.
   * @param array|null $dependencies
   *   (optional) A keyed array of dependencies, for example
   *   ['module' => ['contextual']].
   */
  public function __construct(
    public readonly string $id,
    public readonly string $label,
    public readonly ?string $description = NULL,
    public readonly bool $optional = TRUE,
    ?array $dependencies = NULL,
  ) {
    $this->declaredDependencies = $dependencies;
  }

  /**
   * {@inheritdoc}
   */
  public function get(): array|object {
    $definition = parent::get();
    if (is_array($definition) && $this->declaredDependencies !== NULL && $this->declaredDependencies !== []) {
      $definition['dependencies'] = array_merge_recursive($definition['dependencies'] ?? [], $this->declaredDependencies);
    }
    return $definition;
  }

}
