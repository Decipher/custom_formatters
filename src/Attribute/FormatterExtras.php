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
   *   (optional) A keyed array of dependencies.
   */
  public function __construct(
    public readonly string $id,
    public readonly string $label,
    public readonly ?string $description = NULL,
    public readonly bool $optional = TRUE,
    ?array $dependencies = NULL,
  ) {
    // AttributeBase declares $dependencies (non-readonly) since Drupal 11, so
    // it must not be redeclared here. Cores before that have no such property.
    // @phpstan-ignore function.alreadyNarrowedType
    if (method_exists($this, 'setDependencies')) {
      $this->setDependencies($dependencies);
    }
  }

}
