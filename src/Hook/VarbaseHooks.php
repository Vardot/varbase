<?php

declare(strict_types=1);

namespace Drupal\varbase\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Hook implementations for the Varbase profile.
 */
class VarbaseHooks {

  use StringTranslationTrait;

  /**
   * Constructs a VarbaseHooks object.
   *
   * @param \Drupal\Core\Session\AccountProxyInterface $currentUser
   *   The current user.
   */
  public function __construct(
    protected AccountProxyInterface $currentUser,
  ) {}

  /**
   * Implements hook_toolbar_alter().
   */
  #[Hook('toolbar_alter')]
  public function toolbarAlter(&$items): void {
    if ($this->currentUser->hasPermission('access toolbar')
      && !empty($items['admin_toolbar_tools'])) {
      $items['admin_toolbar_tools']['#attached']['library'][] = 'varbase/toolbar.icon';
    }
  }

  /**
   * Implements hook_form_FORM_ID_alter() for install_configure_form.
   *
   * Allows the profile to alter the site configuration form.
   */
  #[Hook('form_install_configure_form_alter')]
  public function formInstallConfigureFormAlter(&$form, FormStateInterface $form_state): void {
    // Add a placeholder as example that one can choose an arbitrary site name.
    $form['site_information']['site_name']['#attributes']['placeholder'] = $this->t('My Official Site Name');

    // Default site email noreply(at)vardot.com.
    $form['site_information']['site_mail']['#default_value'] = 'noreply@vardot.com';
    $form['site_information']['site_mail']['#attributes']['style'] = 'width: 25em;';

    // Default user 1 username should be 'webmaster'.
    $form['admin_account']['account']['name']['#default_value'] = 'webmaster';
    $form['admin_account']['account']['name']['#attributes']['disabled'] = TRUE;
    $form['admin_account']['account']['mail']['#default_value'] = 'webmaster@vardot.com';
    $form['admin_account']['account']['mail']['#description'] = $this->t('In most cases, and for <a target="_blank" href="@link">Vardot</a>’s specific use, we recommend this to always be <em>webmaster@vardot.com</em>.', ['@link' => 'http://vardot.com']);
  }

}
