<?php
/*
Plugin Name: SmartRecruiters Job Widget
Description: A plugin for displaying vacancies from SmartRecruiters with filters.
Version: 1.0
Author: Viktor Starchenko
*/
require_once 'includes/shortcode.php';
require_once 'includes/settings-page.php';

// Adding a link to the settings page to the plugin list
function sr_plugin_action_links($links) {
    $settings_link = '<a href="admin.php?page=sr_job_widget_settings">Settings</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'sr_plugin_action_links');

function sr_enqueue_assets() {
    wp_register_style( 'sr-job-app', plugins_url( '/assets/css/styles.css', __FILE__ ) );

    wp_register_script(
        'sr-job-app',
        plugins_url('/assets/js/sr-job-app.js', __FILE__),
        [],
        null,
        true
    );

}
add_action('wp_enqueue_scripts', 'sr_enqueue_assets');

function sr_enqueue_admin_assets() {
    wp_enqueue_script('sr-admin-js', plugin_dir_url(__FILE__) . 'assets/js/admin.js', [], null, true);
    wp_localize_script('sr-admin-js', 'ajaxurl', admin_url('admin-ajax.php'));
}
add_action('admin_enqueue_scripts', 'sr_enqueue_admin_assets');

