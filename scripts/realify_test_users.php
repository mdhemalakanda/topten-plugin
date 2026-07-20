<?php
/**
 * WP-CLI helper: convert testuser### accounts into realistic-looking users.
 * Usage (from WordPress root):
 *   php -d mysqli.default_socket="/path/to/mysqld.sock" wp-cli.phar eval-file wp-content/plugins/topten-plugin/scripts/realify_test_users.php
 */

if (php_sapi_name() !== 'cli' && !defined('WP_CLI')) {
    echo "This script is intended to be run via WP-CLI (wp eval-file).\n";
    return;
}

$first_names = array('Liam','Noah','Oliver','Elijah','Emma','Ava','Sophia','Isabella','Mia','Amelia','Lucas','Mason','Ethan','Logan','James','Benjamin','Charlotte','Harper','Evelyn','Abigail');
$last_names = array('Smith','Johnson','Williams','Brown','Jones','Garcia','Miller','Davis','Rodriguez','Martinez','Hernandez','Lopez','Gonzalez','Wilson','Anderson','Thomas','Taylor','Moore','Jackson','Martin');
$domains = array('example.com','mail.test','example.test','demo.test','testmail.local');
$streets = array('Main St','Oak Ave','Maple Dr','Pine St','Cedar Ln','Elm St','Walnut Ave','Cherry Blvd');
$cities = array('Springfield','Fairview','Riverton','Greenville','Madison','Georgetown','Franklin','Clinton');
$countries = array('US','CA','GB','AU');

$users = get_users(array('search' => 'testuser*', 'search_columns' => array('user_login'), 'number' => 0));

if (empty($users)) {
    echo "No test users found (user_login starting with 'testuser').\n";
    return;
}

$i = 0;
foreach ($users as $user) {
    $i++;
    $num = str_pad($i, 3, '0', STR_PAD_LEFT);

    // Pick names deterministically
    $fn = $first_names[$i % count($first_names)];
    $ln = $last_names[$i % count($last_names)];
    $domain = $domains[$i % count($domains)];

    $first = $fn;
    $last = $ln;
    $display = "$first $last";
    $email = strtolower($first . '.' . $last . $num . '@' . $domain);
    $nicename = sanitize_title($first . '-' . $last . $num);

    $user_update = array(
        'ID' => $user->ID,
        'user_email' => $email,
        'display_name' => $display,
        'user_nicename' => $nicename,
    );

    $res = wp_update_user($user_update);
    if (is_wp_error($res)) {
        echo "Error updating user {$user->user_login}: " . $res->get_error_message() . "\n";
        continue;
    }

    // Profile meta
    update_user_meta($user->ID, 'first_name', $first);
    update_user_meta($user->ID, 'last_name', $last);
    update_user_meta($user->ID, 'nickname', $first);
    update_user_meta($user->ID, 'description', "Hi, I'm $display. I love exploring products and writing reviews.");

    // Add some billing-like info to make profiles fuller
    $street = rand(100,999) . ' ' . $streets[$i % count($streets)];
    $city = $cities[$i % count($cities)];
    $postcode = strval(10000 + ($i % 90000));
    $country = $countries[$i % count($countries)];

    update_user_meta($user->ID, 'billing_first_name', $first);
    update_user_meta($user->ID, 'billing_last_name', $last);
    update_user_meta($user->ID, 'billing_company', $first . ' ' . $last . ' LLC');
    update_user_meta($user->ID, 'billing_address_1', $street);
    update_user_meta($user->ID, 'billing_city', $city);
    update_user_meta($user->ID, 'billing_postcode', $postcode);
    update_user_meta($user->ID, 'billing_country', $country);
    update_user_meta($user->ID, 'billing_phone', '555-' . rand(100,999) . '-' . rand(1000,9999));

    // Set display nicename and URL
    wp_update_user(array('ID' => $user->ID, 'user_url' => 'https://www.' . $domain));

    echo "Realified {$user->user_login} -> {$display} <{$email}>\n";
}

echo "Done. Processed " . count($users) . " users.\n";
