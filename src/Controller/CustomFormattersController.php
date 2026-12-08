<?php

declare(strict_types=1);

/**
 * @file
 * Controller for custom formatter administration pages.
 */

namespace Drupal\custom_formatters\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\custom_formatters\FormatterInterface;
use Drupal\custom_formatters\FormatterTypeManager;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Controller for custom formatter administration pages.
 */
class CustomFormattersController extends ControllerBase implements ContainerInjectionInterface {

  /**
   * Constructs a CustomFormattersController object.
   *
   * @param \Drupal\custom_formatters\FormatterTypeManager $formatterTypeManager
   *   The formatter type plugin manager.
   */
  public function __construct(protected FormatterTypeManager $formatterTypeManager) {
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('plugin.manager.custom_formatters.formatter_type')
    );
  }

  /**
   * Provides the formatter creation form.
   *
   * @return array
   *   A formatter creation form.
   */
  public function add(string $formatter_type) {
    $formatter = $this->entityTypeManager()->getStorage('formatter')->create([
      'type' => $formatter_type,
    ]);

    return $this->entityFormBuilder()->getForm($formatter);
  }

  /**
   * Displays add content links for available formatter types.
   *
   * @return array
   *   A render array for a list of the formatter types that can be added.
   */
  public function addList(): array {
    $build = [
      '#theme' => 'formatter_add_list',
    ];

    $content = [];

    // Only use formatter types the user has access to.
    // @todo Add granular permissions system.
    foreach ($this->formatterTypeManager->getDefinitions() as $formatter_type) {
      $content[$formatter_type['id']] = $formatter_type;
    }

    $build['#content'] = $content;

    return $build;
  }

  /**
   * Page title callback for a formatter edit form.
   *
   * @param \Drupal\custom_formatters\FormatterInterface $formatter
   *   The formatter entity.
   *
   * @return string
   *   The formatter edit page title.
   */
  public function editTitle(FormatterInterface $formatter) {
    return $this->t('<em>Edit formatter</em> :title', [':title' => $formatter->label()]);
  }

}
