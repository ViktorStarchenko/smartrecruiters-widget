<?php
// Adding a menu in the admin area
function sr_add_admin_menu() {
    add_menu_page(
        'SmartRecruiters Job Widget',
        'SmartRecruiters',
        'manage_options',
        'sr_job_widget_settings',
        'sr_settings_page',
        'dashicons-analytics',
        90
    );
}
add_action('admin_menu', 'sr_add_admin_menu');

// Function to display the settings page
function sr_settings_page() {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        update_option('sr_company_id', sanitize_text_field($_POST['company_id']));

        // Checking for a value in the $_POST array before updating settings
        update_option('sr_show_job_alert', isset($_POST['show_job_alert']) ? sanitize_text_field($_POST['show_job_alert']) : '');
        update_option('sr_show_remote', isset($_POST['show_remote']) ? sanitize_text_field($_POST['show_remote']) : '');
        update_option('sr_job_alert_title', isset($_POST['job_alert_title']) ? sanitize_text_field($_POST['job_alert_title']) : '');
        update_option('sr_job_alert_description', isset($_POST['job_alert_description']) ? sanitize_text_field($_POST['job_alert_description']) : '');
        update_option('sr_show_region', isset($_POST['show_region']) ? sanitize_text_field($_POST['show_region']) : '');
        update_option('sr_show_city', isset($_POST['show_city']) ? sanitize_text_field($_POST['show_city']) : '');
//        update_option('sr_show_location', isset($_POST['show_location']) ? sanitize_text_field($_POST['show_location']) : '');
        update_option('sr_show_department', isset($_POST['show_department']) ? sanitize_text_field($_POST['show_department']) : '');
        update_option('sr_show_custom_fields', isset($_POST['show_custom_fields']) ? sanitize_text_field($_POST['show_custom_fields']) : '');
        update_option('sr_custom_fields', isset($_POST['custom_fields']) ? sanitize_text_field($_POST['custom_fields']) : '');
        update_option('sr_label_region', isset($_POST['label_region']) ? sanitize_text_field($_POST['label_region']) : '');
        update_option('sr_label_city', isset($_POST['label_city']) ? sanitize_text_field($_POST['label_city']) : '');
//        update_option('sr_label_location', isset($_POST['label_location']) ? sanitize_text_field($_POST['label_location']) : '');
        update_option('sr_label_department', isset($_POST['label_department']) ? sanitize_text_field($_POST['label_department']) : '');
        update_option('sr_label_remote', isset($_POST['label_remote']) ? sanitize_text_field($_POST['label_remote']) : '');

        // Custom label processing
        $custom_labels_raw = isset($_POST['custom_labels']) ? $_POST['custom_labels'] : '';

        if (!empty($custom_labels_raw)) {
            // Let's split based on commas
            $pairs = explode(",", $custom_labels_raw);

            $custom_labels_array = [];

            foreach ($pairs as $pair) {
                // Split into key and value
                $custom_labels = explode(":", trim($pair));

                if (count($custom_labels) == 2) {
                    $key = trim($custom_labels[0]);
                    $value = trim($custom_labels[1]);
                    $custom_labels_array[$key] = $value;
                } else {
                    echo 'Invalid format for key:value pair: ' . $pair;
                }
            }

            // Convert the array to JSON
            $json_custom_labels = json_encode($custom_labels_array);

            if ($json_custom_labels !== false) {
                update_option('sr_custom_labels', $json_custom_labels);
            } else {
                echo 'Failed to save custom labels. Invalid JSON format.';
            }
        }
        update_option('sr_row_clickable', isset($_POST['row_clickable']) ? sanitize_text_field($_POST['row_clickable']) : '');
    }

    ?>
    <div class="wrap">
        <h1>SmartRecruiters Job Widget - Settings</h1>
        <form method="POST">
            <table class="form-table">
                <tr>
                    <th><label for="company_id">Company ID</label></th>
                    <td><input type="text" id="company_id" name="company_id" value="<?php echo get_option('sr_company_id', 'GreencrossPetWellnessCompany'); ?>" />
                        <p class="description">Your company ID in SmartRecruiters (e.g GreencrossPetWellnessCompany)</p></td>
                </tr>
                <tr>
                    <th><label for="show_remote">Show remote job?</label></th>
                    <td><input type="checkbox" id="show_remote" name="show_remote" value="1" <?php checked(get_option('sr_show_remote', '1'), '1'); ?> />
                        <p class="description">Show filter by remote job.</p></td>
                </tr>
                <tr>
                    <th><label for="show_region">Show region?</label></th>
                    <td><input type="checkbox" id="show_region" name="show_region" value="1" <?php checked(get_option('sr_show_region', '1'), '1'); ?> />
                        <p class="description">Show filter by region.</p></td>
                </tr>
                <tr>
                    <th><label for="show_city">Show the city?</label></th>
                    <td><input type="checkbox" id="show_city" name="show_city" value="1" <?php checked(get_option('sr_show_city', '1'), '1'); ?> />
                        <p class="description">Show filter by city.</p></td>
                </tr>
<!--                <tr>-->
<!--                    <th><label for="show_location">Show location?</label></th>-->
<!--                    <td><input type="checkbox" id="show_location" name="show_location" value="1" --><?php //checked(get_option('sr_show_location', '1'), '1'); ?><!-- />-->
<!--                        <p class="description">Show filter by location.</p></td>-->
<!--                </tr>-->
                <tr>
                    <th><label for="show_department">Show department?</label></th>
                    <td><input type="checkbox" id="show_department" name="show_department" value="1" <?php checked(get_option('sr_show_department', '1'), '1'); ?> />
                        <p class="description">Display filter by department.</p></td>
                </tr>
                <tr>
                    <th><label for="show_custom_fields">Show custom fields?</label></th>
                    <td><input type="checkbox" id="show_custom_fields" name="show_custom_fields" value="1" <?php checked(get_option('sr_show_custom_fields', '1'), '1'); ?> />
                        <p class="description">Show filters for custom fields.</p></td>
                </tr>
                <tr>
                    <th><label for="custom_fields">Custom fields</label></th>
                    <td><textarea id="custom_fields" name="custom_fields"><?php echo get_option('sr_custom_fields', ''); ?></textarea>
                        <p class="description">A comma-separated list of custom fields IDs to filter on (e.g., 636b40c2ab82bc07729d291a).</p></td>
                </tr>
                <tr>
                    <th><label for="label_remote">Remote job label</label></th>
                    <td><input type="text" id="label_remote" name="label_remote" value="<?php echo get_option('sr_label_remote', 'Employees can work remotely'); ?>" />
                        <p class="description">Name for the show remote filter. Default: Employees can work remotely</p></td>
                </tr>
                <tr>
                    <th><label for="label_region">Region label</label></th>
                    <td><input type="text" id="label_region" name="label_region" value="<?php echo get_option('sr_label_region', 'Region'); ?>" />
                        <p class="description">Name for the region filter. Default: Region</p></td>
                </tr>
                <tr>
                    <th><label for="label_city">City label</label></th>
                    <td><input type="text" id="label_city" name="label_city" value="<?php echo get_option('sr_label_city', 'City'); ?>" />
                        <p class="description">Name for the city filter. Default: City</p></td>
                </tr>
<!--                <tr>-->
<!--                    <th><label for="label_location">Location label</label></th>-->
<!--                    <td><input type="text" id="label_location" name="label_location" value="--><?php //echo get_option('sr_label_location', 'Location'); ?><!--" />-->
<!--                        <p class="description">Name for the location filter. Default: Location</p></td>-->
<!--                </tr>-->
                <tr>
                    <th><label for="label_department">Department label</label></th>
                    <td><input type="text" id="label_department" name="label_department" value="<?php echo get_option('sr_label_department', 'Department'); ?>" />
                        <p class="description">Name for the department filter. Default: Department</p></td>
                </tr>
                <tr>
                    <th><label for="custom_labels">Custom labels</label></th>
                    <td><textarea id="custom_labels" name="custom_labels"><?php
                            // Getting custom label values ​​from the database
                            $custom_labels_json = get_option('sr_custom_labels', '');

                            // Convert JSON to an array if it is not empty
                            if (!empty($custom_labels_json)) {
                                $custom_labels_array = json_decode($custom_labels_json, true);
                                // Convert the array back to a string in the format "key:value"
                                $custom_labels_string = '';
                                foreach ($custom_labels_array as $key => $value) {
                                    $custom_labels_string .= "$key:$value, ";
                                }
                                // Remove the last comma and space
                                $custom_labels_string = rtrim($custom_labels_string, ', ');
                                echo $custom_labels_string;
                            }
                            ?></textarea>
                        <p class="description">The key:value pair format for labels. You can add multiple pairs separated by commas (for example 636b40c2ab82bc07729d291a:ADMIN Brands, COUNTRY:CF Country, 636b40c2ab82bc07729d291b:Admin Departments)</p></td>
                </tr>
                <tr>
                    <th><label for="show_job_alert">Show job alert button</label></th>
                    <td><input type="checkbox" id="show_job_alert" name="show_job_alert" value="1" <?php checked(get_option('sr_show_job_alert', '1'), '1'); ?> />
                        <p class="description">Show entry form</p></td>
                </tr>
                <tr>
                    <th><label for="job_alert_title">Title for job alert</label></th>
                    <td><input type="text" id="job_alert_title" name="job_alert_title" value="<?php echo get_option('sr_job_alert_title', 'Register for Job Alerts'); ?>" />
                        <p class="description">Default: Register for Job Alerts</p></td>
                </tr>
                <tr>
                    <th><label for="job_alert_description">Descriptionfor job alert</label></th>
                    <td><textarea id="job_alert_description" name="job_alert_description"><?php
                            echo get_option('sr_job_alert_description', 'Register your details and be the first to know when positions become available.');
                            ?></textarea>
                        <p class="description">Default: Register your details and be the first to know when positions become available.</p></td>
                </tr>
                <tr>
                    <th><label for="row_clickable">Make row clickable</label></th>
                    <td><input type="checkbox" id="row_clickable" name="row_clickable" value="1" <?php checked(get_option('sr_row_clickable', '1'), '1'); ?> />
                        <p class="description">Make the entire row clickable instead of just the title</p></td>
                </tr>

            </table>
            <p class="submit">
                <input type="submit" class="button-primary" value="Save settings" />
            </p>
        </form>

        <h2>Example of a job object from SmartRecruiters</h2>
        <button id="fetch-example-job">Get a job example</button>
        <pre id="example-job"></pre>
    </div>

    <div class="wrap">
        <h1>SmartRecruiters Job Widget - Info</h1>
        <p>This plugin allows you to display jobs from SmartRecruiters on your website using the <a href="https://developers.smartrecruiters.com/reference/v1listpostings-1" target="_blank">posting API</a>. Use the shortcode to display filterable jobs.</p>

        <h2>How to use a shortcode</h2>
        <p>Default shortcode [smartrecruiters_jobs] . Use it to add the smartrecruiters widget to your page. The default shortcode uses the settings in the plugin settings.</p>
        <p>The shortcode also has a set of attributes that you can use to manually configure the widget. Parameters added to the shortcode will override the plugin settings.</p>
        <h2>Example of a shortcode with attributes:</h2>
        <pre>
[smartrecruiters_jobs
    company_id="GreencrossPetWellnessCompany"
    data-show-remote="1"
    show_job_alert="1"
    job_alert_title="Register for Job Alerts"
    job_alert_description="Register your details and be the first to know when positions become available."
    show_region="1"
    show_city="1"
    show_location="1"
    show_department="1"
    show_custom_fields="1"
    custom_fields="636b40c2ab82bc07729d291a,636b40c2ab82bc07729d291b"
    label_region="Region"
    label_city="City"
    label_location="Location"
    label_department="Department"
    label_remote="Employees can work remotely"
    custom_labels='{"636b40c2ab82bc07729d291a":"Brands","636b40c2ab82bc07729d291b":"Departments"}'
    row_clickable="1"]
        </pre>
        <strong>Please note that the shortcode should be used as a single line without line breaks. In the example, line breaks for attributes are added for readability.</strong>
        <h2>You can customize shortcode settings such as:</h2>
        <ul>
            <li><strong>company_id</strong> - Your company ID in SmartRecruiters.</li>
            <li><strong>show_*</strong> - Parameters for displaying filters (e.g. show_region, show_city, etc.). Set to 1 to show the option or 0 to hide it</li>
            <li><strong>label_*</strong> - Options for setting your filter label.</li>
            <li><strong>custom_fields</strong> - List of custom fields that you want to use to filter jobs. List the custom field IDs separated by commas, for example "636b40c2ab82bc07729d291a,636b40c2ab82bc07729d291b"</li>
            <li><strong>custom_fields</strong> - List of custom fields and labels for them that you want to use to filter jobs. List the custom field IDs and labels for them in JSON format, for example '{"636b40c2ab82bc07729d291a":"CF Brands","COUNTRY":"CF Country","636b40c2ab82bc07729d291b": "CF Departments"}'</li>
            <li>Shortcode attributes are optional and you can simply skip and not add them if you don't need them.</li>
        </ul>

    </div>
    <?php
}

// API request to get a job example
function sr_get_example_job() {
    $api_url = 'https://api.smartrecruiters.com/v1/companies/GreencrossPetWellnessCompany/postings?limit=1';
    $response = wp_remote_get($api_url);
    if (is_wp_error($response)) {
        return new WP_Error('api_error', 'Unable to get vacancies');
    }

    $body = wp_remote_retrieve_body($response);
    return json_decode($body);
}

// AJAX to get a job example
function sr_ajax_get_example_job() {
    $job = sr_get_example_job();
    if (is_wp_error($job)) {
        wp_send_json_error($job->get_error_message());
    }

    wp_send_json_success($job);
}
add_action('wp_ajax_sr_get_example_job', 'sr_ajax_get_example_job');
