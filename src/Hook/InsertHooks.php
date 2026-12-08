<?php

declare(strict_types=1);

namespace Drupal\custom_formatters\Hook;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Field\FormatterInterface as FieldFormatterInterface;
use Drupal\Core\Field\FormatterPluginManager;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Render\RendererInterface;
use Drupal\custom_formatters\FormatterInterface;
use Drupal\custom_formatters\InsertFieldItemList;
use Drupal\file\FileInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Hook implementations for custom_formatters.
 */
class InsertHooks {

  public function __construct(
    protected readonly ModuleHandlerInterface $moduleHandler,
    protected readonly EntityTypeManagerInterface $entityTypeManager,
    protected readonly LanguageManagerInterface $languageManager,
    #[Autowire(service: 'plugin.manager.field.formatter')]
    protected readonly FormatterPluginManager $formatterPluginManager,
    protected readonly RendererInterface $renderer,
    protected readonly LoggerChannelFactoryInterface $loggerFactory,
  ) {}

  /**
   * Implements hook_insert_styles().
   */
  #[Hook('insert_styles')]
  public function insertStyles(string $insert_type): array {
    if (!$this->moduleHandler->moduleExists('insert')) {
      return [];
    }
    if (!in_array($insert_type, [
      'image',
      'file',
    ], TRUE)) {
      return [];
    }
    $compatible_field_types = $insert_type === 'image' ? [
      'image',
    ] : [
      'file',
      'entity_reference',
    ];
    $formatters = $this->entityTypeManager->getStorage('formatter')->loadByProperties([
      'status' => TRUE,
    ]);
    $styles = [];
    foreach ($formatters as $formatter) {
      $formatter_field_types = $formatter->get('field_types') ?? [];
      if (array_intersect($compatible_field_types, $formatter_field_types) === []) {
        continue;
      }
      $style_name = 'custom_formatters__' . $formatter->id();
      $styles[$style_name] = [
        'label' => $formatter->label(),
        'weight' => 0,
      ];
    }
    return $styles;
  }

  /**
   * Implements hook_insert_render().
   */
  #[Hook('insert_render')]
  public function insertRender(string $style_name, array $vars, array $insert_element): string {
    if (!$this->moduleHandler->moduleExists('insert')) {
      return '';
    }
    if (!str_starts_with($style_name, 'custom_formatters__')) {
      return '';
    }
    $formatter_id = substr($style_name, strlen('custom_formatters__'));
    $formatter = $this->entityTypeManager->getStorage('formatter')->load($formatter_id);
    if (!$formatter instanceof FormatterInterface || !$formatter->status()) {
      return '';
    }
    $file = $vars['file'] ?? NULL;
    if (!$file instanceof FileInterface) {
      return '';
    }
    // Determine the field type based on what the formatter supports.
    $formatter_field_types = $formatter->get('field_types') ?? [];
    $field_type = NULL;
    foreach ([
      'image',
      'file',
      'entity_reference',
    ] as $type) {
      if (in_array($type, $formatter_field_types, TRUE)) {
        $field_type = $type;
        break;
      }
    }
    if ($field_type === NULL) {
      return '';
    }
    // Create a temporary field definition matching the formatter's field type.
    $field_definition = BaseFieldDefinition::create($field_type)->setName('_insert_file')->setTargetEntityTypeId('file');
    // Suppress alt/title for image fields in this context.
    if ($field_type === 'image') {
      $field_definition->setSetting('alt_field', FALSE);
      $field_definition->setSetting('title_field', FALSE);
    }
    // Create a field item list with the file entity reference.
    $items = new InsertFieldItemList($field_definition, '_insert_file', $file, $this->languageManager->getCurrentLanguage()->getId());
    // Build the field item value based on the resolved field type.
    $value = [
      'target_id' => (int) $file->id(),
    ];
    if ($field_type === 'image') {
      $value['alt'] = '';
      $value['title'] = $file->getFilename();
    }
    elseif ($field_type === 'file') {
      $value['display'] = 1;
      $value['description'] = '';
    }
    $items->appendItem($value);
    // Instantiate the field formatter plugin and render.
    $ob_level = ob_get_level();
    try {
      $formatter_instance = $this->formatterPluginManager->createInstance('custom_formatters:' . $formatter_id, [
        'field_definition' => $field_definition,
        'settings' => [],
        'label' => 'hidden',
        'view_mode' => '_custom',
        'third_party_settings' => [],
      ]);
      assert($formatter_instance instanceof FieldFormatterInterface);
      $elements = $formatter_instance->viewElements($items, $items->getLangcode());
      if (empty($elements)) {
        return '';
      }
      return (string) $this->renderer->renderInIsolation($elements);
    }
    catch (\Throwable $e) {
      // Close any output buffers the formatter engine opened before throwing.
      while (ob_get_level() > $ob_level) {
        ob_end_clean();
      }
      $this->loggerFactory->get('custom_formatters')->error('Insert render failed for formatter %id: @message', [
        '%id' => $formatter_id,
        '@message' => $e->getMessage(),
      ]);
      return '';
    }
  }

}
