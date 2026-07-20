<?php
/**
 * WP-CLI helper: create 100 test users cycling through default roles.
 * Usage (from WordPress root):
 *   wp eval-file wp-content/plugins/topten-plugin/scripts/create_test_users.php
 */

if (php_sapi_name() !== 'cli' && !defined('WP_CLI')) {
    echo "This script is intended to be run via WP-CLI (wp eval-file).\n";
    return;
}

$roles = array('subscriber', 'contributor', 'author', 'editor');
$created = 0;

for ($i = 1; $i <= 100; $i++) {
    $num = str_pad($i, 3, '0', STR_PAD_LEFT);
    $user_login = "testuser{$num}";
    $email = "testuser{$num}@example.test";
    $password = wp_generate_password(12, false);

    if (username_exists($user_login) || email_exists($email)) {
        echo "Skipping existing {$user_login}\n";
        continue;
    }

    $user_id = wp_create_user($user_login, $password, $email);
    if (is_wp_error($user_id)) {
        echo "Error creating {$user_login}: " . $user_id->get_error_message() . "\n";
        continue;
    }

    $role = $roles[(($i - 1) % count($roles))];
    $wp_user = new WP_User($user_id);
    $wp_user->set_role($role);

    echo "Created {$user_login} ({$email}) with role {$role} and password: {$password}\n";
    $created++;
}

echo "Done. Created {$created} users.\n";
