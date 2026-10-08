<?php

declare(strict_types=1);

/**
 * @file
 * Defines the FormatterType attribute object for formatter type plugins.
 */

namespace Drupal\custom_formatters\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;

/**
 * Defines a formatter type attribute object.
 *
 * @see \Drupal\custom_formatters\Annotation\FormatterType
 * @see \Drupal\custom_formatters\FormatterTypeManager
 * @see plugin_api
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class FormatterType extends Plugin {

  /**
   * Constructs a FormatterType attribute.
   *
   * @param string $id
   *   The formatter type plugin ID.
   * @param string $label
   *   The formatter type plugin label.
   * @param string|null $description
   *   (optional) A description of the formatter type.
   * @param bool $multipleFields
   *   (optional) Whether the formatter type plugin supports multiple fields.
   */
  public function __construct(
    public readonly string $id,
    public readonly string $label,
    public readonly ?string $description = NULL,
    public readonly bool $multipleFields = FALSE,
  ) {}

}
