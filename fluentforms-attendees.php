<?php
/*
 * Plugin Name: Fluent Forms - Attendees
 * Plugin URI: https://staces.be/
 * Description: Add-on to Fluent Forms that automatically creates additional entries for attendees.
 * Version: 1.1.1
 * Author: Cedric Staces
 * Author URI: https://staces.be/
 * Domain Path: /lang
 * License: GPL2
*/
if (!defined('ABSPATH')) exit; // Exit if accessed directly.

define('FLUENT_BLOCK_NAME', 'multi_attendees');
define('IS_FF_PRO', is_plugin_active('fluentformpro/fluentformpro.php'));

require_once __DIR__ . '/includes/multiAttendeesContainer.php';
require_once __DIR__ . '/includes/submissionInserted.php';

add_action('fluentform/loaded', function () {
    if(IS_FF_PRO){
        new MultiAttendeesContainer();
    }
});

add_action( 'admin_notices', 'ff_multi_attendees_admin_notices');
function ff_multi_attendees_admin_notices() {
    if(!IS_FF_PRO){
        wp_admin_notice( __('You need the "Fluent Forms PRO" plugin to use the "'.(get_plugin_data( __FILE__ ))['Name'].'" plugin!', 'fluentforms-attendees'), [ 'type' => 'warning' ] );
    }
}

register_activation_hook(__FILE__, 'fluentforms_invitations_activate');
function fluentforms_invitations_activate(){
    update_option('fluentforms_attendees_actived', true);
}

register_deactivation_hook(__FILE__, 'fluentforms_invitations_deactivate');
function fluentforms_invitations_deactivate(){
    delete_option('fluentforms_attendees_actived');
}