<?php

declare(strict_types=1);

namespace Drupal\varbase\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\RecipeKit\Installer\Hooks;

/**
 * Hook implementations for the Varbase profile.
 */
class VarbaseHooks {

  /**
   * Implements hook_form_alter().
   */
  #[Hook('form_alter')]
  public function formAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    Hooks::formAlter($form, $form_state, $form_id);

    // RecipeKit names user 1 `admin` and leaves the email empty. Varbase sites
    // are set up with a `webmaster` account, the same account
    // `ddev install-varbase` creates, so keep the browser installer consistent
    // with that.
    if ($form_id === 'install_configure_form') {
      $form['admin_account']['account']['name']['#default_value'] = 'webmaster';
      $form['admin_account']['account']['mail']['#default_value'] ??= '';
      if (empty($form['admin_account']['account']['mail']['#default_value'])) {
        $form['admin_account']['account']['mail']['#default_value'] = 'webmaster@vardot.com';
      }
    }
  }

}
