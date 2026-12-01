<?php

declare(strict_types=1);

namespace Drupal\Tests\custom_formatters\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\custom_formatters\InsertFieldItemList;
use Drupal\file\Entity\File;
use Drupal\KernelTests\KernelTestBase;

/**
 * Tests the field item list that wraps a file for Insert rendering.
 *
 * Drupal 12 adds a public $entity property to EntityReferenceFieldItemList.
 * The wrapped file must not live in a property of that name, or the class
 * cannot be loaded at all.
 *
 * @group custom_formatters
 */
#[Group('custom_formatters')]
#[RunTestsInSeparateProcesses]
class InsertFieldItemListTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'custom_formatters',
    'field',
    'file',
    'system',
    'user',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('file');
    $this->installEntitySchema('user');
  }

  /**
   * Tests that the list returns the wrapped file as its entity.
   */
  public function testGetEntityReturnsWrappedFile(): void {
    $file = File::create([
      'uri' => 'public://example.txt',
      'filename' => 'example.txt',
    ]);
    $file->save();

    $definition = BaseFieldDefinition::create('file')
      ->setName('_insert_file')
      ->setTargetEntityTypeId('file');
    $items = new InsertFieldItemList($definition, '_insert_file', $file, 'en');
    $items->setValue([['target_id' => (int) $file->id()]]);

    $this->assertSame($file, $items->getEntity());
    $this->assertSame('en', $items->getLangcode());
    $this->assertSame((int) $file->id(), (int) $items->first()?->get('target_id')->getValue());
  }

}
