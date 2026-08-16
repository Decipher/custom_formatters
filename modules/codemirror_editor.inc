<?php

/**
 * @file
 * CodeMirror Editor integration for Custom Formatters.
 *
 * Loaded automatically by hook_module_implements_alter() when the
 * codemirror_editor module is installed.
 */

declare(strict_types=1);

use Drupal\Core\Hook\Attribute\LegacyHook;
use Drupal\custom_formatters\Hook\CodemirrorEditorHooks;

/**
 * Implements hook_codemirror_mode_info_alter().
 */
#[LegacyHook]
function custom_formatters_codemirror_mode_info_alter(array &$modes): void {
  \Drupal::service(CodemirrorEditorHooks::class)->codemirrorModeInfoAlter($modes);
}

/**
 * Implements hook_codemirror_editor_assets_alter().
 */
#[LegacyHook]
function custom_formatters_codemirror_editor_assets_alter(array &$assets): void {
  \Drupal::service(CodemirrorEditorHooks::class)->codemirrorEditorAssetsAlter($assets);
}

/**
 * Implements hook_library_info_alter().
 */
#[LegacyHook]
function custom_formatters_library_info_alter(array &$libraries, string $extension): void {
  \Drupal::service(CodemirrorEditorHooks::class)->libraryInfoAlter($libraries, $extension);
}
