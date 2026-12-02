<?php

declare(strict_types=1);

namespace Drupal\Tests\custom_formatters\Traits;

use Drupal\user\UserInterface;

/**
 * Narrows a created test user to a user.
 */
trait CreatedUserTrait {

  /**
   * Returns the created user, or fails if it was not created.
   *
   * Drupal 10 types createUser() as User|false and Drupal 11 types it as
   * UserInterface. A plain assertion fails static analysis on one of them.
   *
   * @param mixed $account
   *   The value that createUser() returned.
   *
   * @return \Drupal\user\UserInterface
   *   The user.
   */
  protected function asUser(mixed $account): UserInterface {
    if (!$account instanceof UserInterface) {
      throw new \LogicException('The test user was not created.');
    }
    return $account;
  }

}
