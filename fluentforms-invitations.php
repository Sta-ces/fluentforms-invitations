<?php
/*
 * Plugin Name: Fluent Forms - Invitations
 * Plugin URI: https://staces.be/
 * Description: Add-on to Fluent Forms that automatically creates additional entries for invited users (via a repeater field).
 * Version: 1.0.0
 * Author: Cedric Staces
 * Author URI: https://staces.be/
 * Domain Path: /lang
 * License: GPL2
*/
if (!defined('ABSPATH')) exit; // Stop direct access

use FluentForm\App\Services\Form\SubmissionHandlerService;

define('FLUENT_INVITE_VERSION', '1.0.0');
define('FLUENT_INVITE_NAME', 'invite_repeater_container');

add_action('fluentform/submission_inserted', 'fluentforms_invitations_handle_submission', 10, 3);
function fluentforms_invitations_handle_submission($insertId, $formData, $form) {
    $repeater_name = FLUENT_INVITE_NAME;

    // Check if Fluent Forms service exists
    if (!class_exists('\FluentForm\App\Services\Form\SubmissionHandlerService')) {
        error_log('[FluentForms Invitations] SubmissionHandlerService class not found.');
        return;
    }

    // If the repeater doesn’t exist or is empty, we leave
    if (empty($formData[$repeater_name]) || !is_array($formData[$repeater_name])) {
        return;
    }
    
    $handler = new SubmissionHandlerService();

    // Each element of the repeater is a sub-inscription
    foreach ($formData[$repeater_name] as $invite) {
        // We secure the expected values
        $names = sanitize_text_field($invite[0] ?? '');
        $email = sanitize_email($invite[1] ?? '');

        if (empty($email)) {
            continue; // we ignore the empty lines
        }

        // Preparation of data for this sub-registration
        $entryData = [
            'names'         => $names,
            'email'         => $email,
			FLUENT_INVITE_NAME => [],
            'invite_parent' => [
                'id_invite_parent' => $insertId,
                'names_parent' => $formData['names'],
                'email_parent' => $formData['email']
            ]
        ];

        // Construction of the structure expected by Fluent Forms
        $formattedData = array_merge($formData, $entryData);

        try {
            $response = $handler->handleSubmission($formattedData, $form->id);

            if (is_wp_error($response)) {
                error_log('Error creating guest entry: ' . $response->get_error_message());
            } else {
                error_log('New entry created for guest: ' . ($email ?? ''));
            }

        } catch (Exception $e) {
            error_log('Exception creation guest entry: ' . $e->getMessage());
        }
    }
}

register_activation_hook(__FILE__, 'fluentforms_invitations_activate');
function fluentforms_invitations_activate(){
    if (!current_user_can('activate_plugins')) return;
    flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, 'fluentforms_invitations_deactivate');
function fluentforms_invitations_deactivate(){
    if (!current_user_can('activate_plugins')) return;
    flush_rewrite_rules();
}