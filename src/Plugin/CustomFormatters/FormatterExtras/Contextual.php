<?php

declare(strict_types=1);

/**
 * @file
 * Contextual links integration plugin for custom formatters.
 */

namespace Drupal\custom_formatters\Plugin\CustomFormatters\FormatterExtras;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\custom_formatters\FormatterExtrasBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

define('CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_DISABLED', 0);
define('CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_ENABLED', 1);

/**
 * Contextual links optional integration plugin.
 *
 * @FormatterExtras(
 *   id = "contextual",
 *   label = "Contextual links",
 *   description = "Behaviour for Contextual links integration.",
 *   dependencies = {
 *     "module" = {
 *       "contextual"
 *     }
 *   }
 * )
 */
class Contextual extends FormatterExtrasBase implements ContainerFactoryPluginInterface {

  /**
   * The service ID of the contextual links serializer.
   */
  protected const SERIALIZER = 'Drupal\contextual\ContextualLinksSerializer';

  /**
   * Constructs a Contextual object.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin ID for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Symfony\Component\HttpFoundation\RequestStack $requestStack
   *   The request stack.
   * @param object|null $contextualLinksSerializer
   *   The contextual links serializer. It exists from Drupal 11.4, so it is
   *   typed as an object for older cores.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected RequestStack $requestStack,
    protected ?object $contextualLinksSerializer = NULL,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('request_stack'),
      // The serializer service replaces _contextual_links_to_id() from Drupal
      // 11.4. Older cores do not have it.
      $container->get(self::SERIALIZER, ContainerInterface::NULL_ON_INVALID_REFERENCE),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function settingsForm(): array {
    $form = [];

    $form['mode'] = [
      '#type'          => 'radios',
      '#title'         => $this->t('Mode'),
      '#options'       => [
        CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_DISABLED => $this->t('Disabled'),
        CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_ENABLED  => $this->t('Enabled'),
      ],
      '#default_value' => $this->entity->getThirdPartySetting('contextual', 'mode', CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_ENABLED),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function settingsSave(array $form, FormStateInterface $form_state): void {
    $this->entity->setThirdPartySetting('contextual', 'mode', $form_state->getValues()['extras']['contextual']['mode']);
  }

  /**
   * {@inheritdoc}
   */
  public function formatterViewElementsAlter(array &$element): void {
    $request_format = $this->requestStack->getCurrentRequest()?->getRequestFormat() ?? 'html';
    if ($request_format === 'html' && $this->entity->getThirdPartySetting('contextual', 'mode', CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_ENABLED) == CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_ENABLED) {
      // Wrap the first element in a container so contextual links can be added
      // as a sibling without overwriting the formatter's render output.
      $element[0] = ['markup' => $element[0]];
      $element[0]['contextual_links'] = [
        '#type' => 'contextual_links_placeholder',
        '#id'   => $this->linksToId([
          'custom_formatters' => [
            'route_parameters' => ['formatter' => $this->entity->id()],
          ],
        ]),
      ];
      $element['#attributes']['class'][] = 'contextual-region';
    }
  }

  /**
   * Serializes contextual links into an ID.
   *
   * @param array $contextual_links
   *   The contextual links, keyed by group.
   *
   * @return string
   *   The contextual links ID.
   */
  protected function linksToId(array $contextual_links): string {
    if ($this->contextualLinksSerializer && method_exists($this->contextualLinksSerializer, 'linksToId')) {
      return $this->contextualLinksSerializer->linksToId($contextual_links);
    }
    // Drupal 12 removes this function, and always has the serializer.
    if (function_exists('_contextual_links_to_id')) {
      return _contextual_links_to_id($contextual_links);
    }
    return '';
  }

}
