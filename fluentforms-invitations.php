<?php
/*
 * Plugin Name: Fluent Forms - Attendees
 * Plugin URI: https://staces.be/
 * Description: Add-on to Fluent Forms that automatically creates additional entries for attendees.
 * Version: 1.1.0
 * Author: Cedric Staces
 * Author URI: https://staces.be/
 * Domain Path: /lang
 * License: GPL2
*/
if (!defined('ABSPATH')) exit; // Exit if accessed directly.

define('FLUENT_BLOCK_NAME', 'multi_attendees');

require_once __DIR__ . '/includes/multiAttendeesField.php';
require_once __DIR__ . '/includes/submissionInserted.php';

add_action('fluentform/loaded', function () {
    new MultiAttendeesField();
});

add_action( 'admin_notices', 'srfb_admin_notices');
function srfb_admin_notices() {
    if(!is_plugin_active('fluentformpro/fluentformpro.php')){
        wp_admin_notice( __('You need Fluent Form PRO plugin!'), [ 'type' => 'warning' ] );
    }
}

register_activation_hook(__FILE__, 'fluentforms_invitations_activate');
function fluentforms_invitations_activate(){
    update_option('fluentforms_attendees_actived', true);
    flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, 'fluentforms_invitations_deactivate');
function fluentforms_invitations_deactivate(){
    delete_option('fluentforms_attendees_actived');
    flush_rewrite_rules();
}