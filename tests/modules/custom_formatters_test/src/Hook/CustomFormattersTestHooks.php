<?php

declare(strict_types=1);

namespace Drupal\custom_formatters_test\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for custom_formatters_test.
 */
class CustomFormattersTestHooks {

  /**
   * Implements hook_ctools_plugin_api().
   */
  #[Hook('ctools_plugin_api')]
  public function ctoolsPluginApi(string $module, string $api): ?array {
    if ($module === 'custom_formatters' && $api === 'custom_formatters') {
      return [
        'version' => 2,
      ];
    }
    return NULL;
  }

  /**
   * Implements hook_custom_formatters_defaults().
   */
  #[Hook('custom_formatters_defaults')]
  public function customFormattersDefaults(): array {
    $formatter = new \stdClass();
    $formatter->disabled = FALSE;
    /* Edit this to true to make a default formatter disabled initially */
    $formatter->api_version = 2;
    $formatter->name = 'test_formatter';
    $formatter->label = 'Test Formatter';
    $formatter->description = '';
    $formatter->mode = 'php';
    $formatter->field_types = 'text_with_summary';
    $formatter->code = "return array(array('#markup' => 'test'));";
    $formatter->fapi = '';
    return [
      'test_formatter' => $formatter,
    ];
  }

}
