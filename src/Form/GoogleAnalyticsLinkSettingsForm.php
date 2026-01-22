<?php

namespace Drupal\google_analytics_link\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure Google Analytics Link settings for this site.
 */
class GoogleAnalyticsLinkSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'google_analytics_link_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['google_analytics_link.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('google_analytics_link.settings');

    $form['google_analytics_account'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Google Analytics Account ID'),
      '#default_value' => $config->get('google_analytics_account'),
      '#description' => $this->t('The Account ID (e.g., 28487167) used in the GA4 URL (a{AccountID}p{PropertyID}).'),
    ];

    $form['google_analytics_property'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Google Analytics Property ID'),
      '#default_value' => $config->get('google_analytics_property'),
      '#description' => $this->t('The Property ID (e.g., 354888128) used in the GA4 URL (a{AccountID}p{PropertyID}).'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('google_analytics_link.settings')
      ->set('google_analytics_account', $form_state->getValue('google_analytics_account'))
      ->set('google_analytics_property', $form_state->getValue('google_analytics_property'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
