<?php

declare(strict_types=1);

namespace Drupal\Tests\custom_formatters\Unit\Attribute;

use Drupal\custom_formatters\Attribute\FormatterExtras;
use Drupal\custom_formatters\Plugin\CustomFormatters\FormatterExtras\Contextual;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests the FormatterExtras plugin attribute.
 *
 * @group custom_formatters
 */
#[CoversClass(FormatterExtras::class)]
#[Group('custom_formatters')]
class FormatterExtrasTest extends UnitTestCase {

  /**
   * Tests the definition built from the attribute.
   */
  public function testGet(): void {
    $attribute = new FormatterExtras(
      id: 'test_extra',
      label: 'Test extra',
      description: 'A test extra.',
      optional: FALSE,
    );
    $attribute->setClass(Contextual::class);
    $attribute->setProvider('custom_formatters_test');

    $definition = $attribute->get();
    $this->assertIsArray($definition);
    $this->assertSame('test_extra', $definition['id']);
    $this->assertSame('Test extra', $definition['label']);
    $this->assertSame('A test extra.', $definition['description']);
    $this->assertFalse($definition['optional']);
    $this->assertSame(Contextual::class, $definition['class']);
    $this->assertSame('custom_formatters_test', $definition['provider']);
    $this->assertArrayNotHasKey('dependencies', $definition);
    $this->assertArrayNotHasKey('declaredDependencies', $definition);
  }

  /**
   * Tests that declared dependencies reach the definition.
   *
   * FormatterExtrasManager::validateDependencies() reads them from there to
   * drop an extra whose module is not installed.
   */
  public function testGetKeepsDeclaredDependencies(): void {
    $attribute = new FormatterExtras(
      id: 'test_extra',
      label: 'Test extra',
      dependencies: ['module' => ['contextual']],
    );
    $attribute->setClass(Contextual::class);

    $definition = $attribute->get();
    $this->assertIsArray($definition);
    $this->assertSame(['contextual'], $definition['dependencies']['module']);
    $this->assertTrue($definition['optional']);
    $this->assertArrayNotHasKey('declaredDependencies', $definition);
  }

}
