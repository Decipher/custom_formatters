<?php

declare(strict_types=1);

namespace Drupal\Tests\custom_formatters\Unit\Attribute;

use Drupal\custom_formatters\Attribute\FormatterType;
use Drupal\custom_formatters\Plugin\CustomFormatters\FormatterType\Twig;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests the FormatterType plugin attribute.
 *
 * @group custom_formatters
 */
#[CoversClass(FormatterType::class)]
#[Group('custom_formatters')]
class FormatterTypeTest extends UnitTestCase {

  /**
   * Tests the definition built from the attribute.
   */
  public function testGet(): void {
    $attribute = new FormatterType(
      id: 'test_type',
      label: 'Test type',
      description: 'A test formatter type.',
      multipleFields: TRUE,
    );
    $attribute->setClass(Twig::class);

    $definition = $attribute->get();
    $this->assertIsArray($definition);
    $this->assertSame('test_type', $definition['id']);
    $this->assertSame('Test type', $definition['label']);
    $this->assertSame('A test formatter type.', $definition['description']);
    $this->assertTrue($definition['multipleFields']);
    $this->assertSame(Twig::class, $definition['class']);
  }

  /**
   * Tests the defaults of the optional arguments.
   */
  public function testDefaults(): void {
    $attribute = new FormatterType(id: 'test_type', label: 'Test type');
    $attribute->setClass(Twig::class);

    $definition = $attribute->get();
    $this->assertIsArray($definition);
    $this->assertNull($definition['description']);
    $this->assertFalse($definition['multipleFields']);
  }

}
