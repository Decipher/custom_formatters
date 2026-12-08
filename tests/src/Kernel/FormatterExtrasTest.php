<?php

declare(strict_types=1);

namespace Drupal\Tests\custom_formatters\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Drupal\Core\Form\FormState;
use Drupal\custom_formatters\FormatterExtrasManager;
use Drupal\custom_formatters\FormatterInterface;
use Drupal\KernelTests\KernelTestBase;

/**
 * Tests how formatter extras plugins are invoked and shown on the form.
 *
 * The Contextual links plugin is the only extras plugin the module ships. It
 * needs the Contextual module, so that module is enabled here.
 *
 * @see \Drupal\custom_formatters\FormatterExtrasManager
 * @see \Drupal\custom_formatters\Form\FormatterForm::getFormatterExtrasForm()
 *
 * @group custom_formatters
 */
#[Group('custom_formatters')]
#[RunTestsInSeparateProcesses]
class FormatterExtrasTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'contextual',
    'custom_formatters',
    'field',
    'system',
    'user',
  ];

  /**
   * The formatter extras plugin manager.
   */
  private FormatterExtrasManager $extrasManager;

  /**
   * The formatter entity used in tests.
   */
  private FormatterInterface $formatter;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('formatter_setting');
    $this->installConfig('custom_formatters');

    $this->extrasManager = \Drupal::service('plugin.manager.custom_formatters.formatter_extras');

    $formatter = \Drupal::entityTypeManager()
      ->getStorage('formatter')
      ->create([
        'id' => 'extras_test',
        'label' => 'Extras test',
        'type' => 'html_token',
        'field_types' => ['string'],
        'data' => '[node:title]',
      ]);
    \assert($formatter instanceof FormatterInterface);
    $formatter->save();
    $this->formatter = $formatter;
  }

  /**
   * Tests that invoke() returns what the plugin method returns.
   */
  public function testInvokeReturnsPluginResult(): void {
    $result = $this->extrasManager->invoke('contextual', 'settingsForm', $this->formatter);

    $this->assertIsArray($result);
    $this->assertSame('radios', $result['mode']['#type']);
    $this->assertSame(CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_ENABLED, $result['mode']['#default_value']);
  }

  /**
   * Tests that invoke() passes any extra arguments on to the plugin method.
   */
  public function testInvokePassesExtraArguments(): void {
    $this->extrasManager->invoke('contextual', 'settingsSave', $this->formatter, [], $this->createModeFormState());

    $this->assertSame(CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_DISABLED, $this->formatter->getThirdPartySetting('contextual', 'mode'));
  }

  /**
   * Tests that invoke() returns FALSE for an unknown plugin or method.
   */
  public function testInvokeReturnsFalseWhenNotApplicable(): void {
    $this->assertFalse($this->extrasManager->invoke('missing_plugin', 'settingsForm', $this->formatter));
    $this->assertFalse($this->extrasManager->invoke('contextual', 'missingMethod', $this->formatter));
  }

  /**
   * Tests that invokeAll() keys each plugin result by its plugin ID.
   */
  public function testInvokeAllCollectsResultsByPluginId(): void {
    $results = $this->extrasManager->invokeAll('settingsForm', $this->formatter);

    $this->assertSame(['contextual'], array_keys($results));
    $this->assertSame('radios', $results['contextual']['mode']['#type']);
  }

  /**
   * Tests that invokeAll() passes extra arguments and skips empty results.
   */
  public function testInvokeAllPassesExtraArguments(): void {
    $results = $this->extrasManager->invokeAll('settingsSave', $this->formatter, [], $this->createModeFormState());

    $this->assertSame([], $results);
    $this->assertSame(CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_DISABLED, $this->formatter->getThirdPartySetting('contextual', 'mode'));
  }

  /**
   * Tests that the formatter form shows each extras plugin's settings.
   */
  public function testFormatterFormIncludesExtrasSettings(): void {
    $form_object = \Drupal::entityTypeManager()->getFormObject('formatter', 'edit');
    $form_object->setEntity($this->formatter);

    $form = \Drupal::formBuilder()->getForm($form_object);

    $this->assertTrue($form['extras']['#tree']);
    $this->assertSame('details', $form['extras']['contextual']['#type']);
    $this->assertSame('Contextual links', (string) $form['extras']['contextual']['#title']);
    $this->assertSame('Behaviour for Contextual links integration.', (string) $form['extras']['contextual']['#description']);
    $this->assertSame('additional_settings', $form['extras']['contextual']['#group']);
    $this->assertSame('radios', $form['extras']['contextual']['mode']['#type']);
  }

  /**
   * Creates a form state that turns the contextual links mode off.
   */
  private function createModeFormState(): FormState {
    $form_state = new FormState();
    $form_state->setValue(['extras', 'contextual', 'mode'], CUSTOM_FORMATTERS_EXTRAS_CONTEXTUAL_DISABLED);
    return $form_state;
  }

}
