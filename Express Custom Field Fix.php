<?php
/**
 * Plugin Name: ES Custom Fields Fix
 * Description: Adds selected custom fields to the Audience Activity data in Icegram Express by attaching field values and labels to each contact.
 */

add_action('plugins_loaded', function () {
    add_filter('ig_es_add_custom_field_info_into_audience_activity', 'ig_es_add_custom_field', 10, 1);
});

function ig_es_add_custom_field($contacts) {
    if (empty($contacts) || !is_array($contacts)) {
        return $contacts;
    }

    global $wpdb;
    $custom_fields_table = $wpdb->prefix . 'ig_custom_fields';

    $custom_fields_map = $wpdb->get_results(
        "SELECT slug, label FROM {$custom_fields_table}",
        OBJECT_K
    );

    foreach ($contacts as &$contact_data) {

        if (!is_array($contact_data)) {
            continue;
        }

        $contact_id = isset($contact_data['id']) ? $contact_data['id'] : 0;

        if ($contact_id) {

            if (!isset($contact_data['custom_fields'])) {
                $contact_data['custom_fields'] = array();
            }

            if (!empty($contact_data['cf_longtext_phonenumber'])) {
                $slug = 'cf_longtext_phonenumber';

                $label = (is_array($custom_fields_map) && isset($custom_fields_map[$slug]->label))
                    ? $custom_fields_map[$slug]->label
                    : 'Contact';

                $contact_data['custom_fields'][$slug] = array(
                    'value' => $contact_data['cf_longtext_phonenumber'],
                    'label' => $label
                );
            }

            if (!empty($contact_data['cf_varchar_radio_how_would_you_prefer_to_hear_from_us'])) {
                $slug = 'cf_varchar_radio_how_would_you_prefer_to_hear_from_us';

                $label = (is_array($custom_fields_map) && isset($custom_fields_map[$slug]->label))
                    ? $custom_fields_map[$slug]->label
                    : 'Contact';

                $contact_data['custom_fields'][$slug] = array(
                    'value' => $contact_data['cf_varchar_radio_how_would_you_prefer_to_hear_from_us'],
                    'label' => $label
                );
            }
        }
    }

    return $contacts;
}