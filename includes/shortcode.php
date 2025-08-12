<?php
function sr_job_list_shortcode($atts) {
    $atts = shortcode_atts([
        'company_id' => get_option('sr_company_id', 'GreencrossPetWellnessCompany'),
        'show_remote' => get_option('sr_show_remote', '1'),
        'show_job_alert' => get_option('sr_show_job_alert', '1'),
        'job_alert_title' => get_option('sr_job_alert_title', 'Register for Job Alerts'),
        'job_alert_description' => get_option('sr_job_alert_description', 'Register your details and be the first to know when positions become available.'),
        'show_region' => get_option('sr_show_region', '1'),
        'show_city' => get_option('sr_show_city', '1'),
        'show_location' => get_option('sr_show_location', '1'),
        'show_department' => get_option('sr_show_department', '1'),
        'show_custom_fields' => get_option('sr_show_custom_fields', '1'),
        'custom_fields' => get_option('sr_custom_fields', ''),
        'label_region' => get_option('sr_label_region', 'Region'),
        'label_city' => get_option('sr_label_city', 'City'),
        'label_location' => get_option('sr_label_location', 'Location'),
        'label_department' => get_option('sr_label_department', 'Department'),
        'label_remote' => get_option('sr_label_remote', 'Employees can work remotely'),
        'custom_labels' => get_option('sr_custom_labels', ''),
        'row_clickable' => get_option('sr_row_clickable', ''),
    ], $atts);

    ob_start();
    ?>
    <?php if ($atts['show_job_alert'] === '1') { ?>
        <div class="sr-show-alert-container">
            <div id="sr-plugins" data-configuration-id="CBD91EAB-6F58-4246-B7BD-D68471892170" data-bg="001939" data-lang="" data-dc-id="DCRA1"></div>

            <?php if (!empty($atts['job_alert_title'])) { ?>
                <div><h3 class="sr_job_alert_title"><?= esc_html($atts['job_alert_title']); ?></h3></div>
            <?php } ?>

            <?php if (!empty($atts['job_alert_description'])) { ?>
                <div class="sr_job_alert_description"><p><?= esc_html($atts['job_alert_description']); ?></p></div>
            <?php } ?>

            <div class="sr-show-alert-list">
                <!--Join our Talent Community-->
                <span class="open-side-popup"><a class="sr-reset-filters" href="https://join.smartrecruiters.com/GreencrossPetWellnessCompany/b68847e9-7ac7-4bd2-ba1d-c7169852cbff-join-our-talent-community">Join our Talent Community</a></span>
                <!--Notify Me a Job-->
                <div id="sr-alert-button" data-type="WITH_ICON"></div>
                <script>(function(d, s, id) {
                        var js, fjs = d.getElementsByTagName(s)[0]
                        if (d.getElementById(id)) return
                        js = d.createElement(s); js.id = id
                        js.src = "https://subscriptions.smartrecruiters.com/widget/v1/sr-job-alerts.js?dcr_id=DCRA1"
                        fjs.parentNode.insertBefore(js, fjs)
                    }(document, 'script', 'sr-jsplugins'))
                </script>
                <script type='text/javascript' src='https://static.smartrecruiters.com/job-widget/1.6.10/script/smart_widget.js'></script>
            </div>
        </div>
    <?php } ?>

    <div id="sr-job-app"
         data-company-id="<?php echo esc_attr($atts['company_id']); ?>"
         data-show-remote="<?php echo esc_attr($atts['show_remote']); ?>"
         data-show-job-alert="<?php echo esc_attr($atts['show_job_alert']); ?>"
         data-job-alert-title="<?php echo esc_attr($atts['job_alert_title']); ?>"
         data-job-alert-description="<?php echo esc_attr($atts['job_alert_description']); ?>"
         data-show-region="<?php echo esc_attr($atts['show_region']); ?>"
         data-show-city="<?php echo esc_attr($atts['show_city']); ?>"
         data-show-location="<?php echo esc_attr($atts['show_location']); ?>"
         data-show-department="<?php echo esc_attr($atts['show_department']); ?>"
         data-show-custom-fields="<?php echo esc_attr($atts['show_custom_fields']); ?>"
         data-custom-fields="<?php echo esc_attr($atts['custom_fields']); ?>"
         data-label-region="<?php echo esc_attr($atts['label_region']); ?>"
         data-label-city="<?php echo esc_attr($atts['label_city']); ?>"
         data-label-location="<?php echo esc_attr($atts['label_location']); ?>"
         data-label-department="<?php echo esc_attr($atts['label_department']); ?>"
         data-label-remote="<?php echo esc_attr($atts['label_remote']); ?>"
         data-custom-labels='<?php echo esc_attr($atts['custom_labels']); ?>'
         data-row-clickable='<?php echo esc_attr($atts['row_clickable']); ?>'
    ></div>
    <?php
    wp_enqueue_script('sr-job-app');
    wp_enqueue_style( 'sr-job-app' );
    return ob_get_clean();
}

add_shortcode('smartrecruiters_jobs', 'sr_job_list_shortcode');
