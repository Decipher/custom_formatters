<?php

/**
 * @file
 * Insert module integration for Custom Formatters.
 *
 * Loaded automatically by hook_module_implements_alter() when the
 * insert module is installed.
 */

declare(strict_types=1);

use Drupal\Core\Hook\Attribute\LegacyHook;
use Drupal\custom_formatters\Hook\InsertHooks;

/**
 * Implements hook_insert_styles().
 */
#[LegacyHook]
function custom_formatters_insert_styles(string $insert_type): array {
  return \Drupal::service(InsertHooks::class)->insertStyles($insert_type);
}

/**
 * Implements hook_insert_render().
 */
#[LegacyHook]
function custom_formatters_insert_render(string $style_name, array $vars, array $insert_element): string {
  return \Drupal::service(InsertHooks::class)->insertRender($style_name, $vars, $insert_element);
}
