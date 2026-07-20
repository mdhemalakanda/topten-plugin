<?php
/**
 * Plugin Name: Users and User Data
 */
// check if user is logged in.
add_action('wp_footer', function() {
    if( is_user_logged_in() ) {
        echo '<h4>user is logged in</h4>';
    } else {
        echo '<h4>user is not logged in</h4>';
    }
});

// get users.
add_action('init', function() {
    $users = get_users([
        'role' => 'subscriber'
    ]);
    // error_log(print_r($users, true));
});


/**
 * Creating new user
 */
function topten_insert_user() {
    if( username_exists( 'johndoe' ) ) {
        return;
    }

    $user = wp_insert_user(
        [
            'user_pass' => '123',
            'user_login' => 'johndoe',
            'user_nickname' => 'johndoe',
            'user_email' => 'johndoe@gmail.com',
            'display_name' => 'johndoe',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'role' => 'subscriber'
        ]
    );

    if( is_wp_error($user) ) {
        echo $user->get_error_message();
    }
}
add_action('init', 'topten_insert_user');

function topten_create_user() {
    if( username_exists( 'mdhemalakhand' ) ) {
        return;
    }
    wp_create_user( 'mdhemalakhand', '123', 'hemal@gamil.com' );
}
add_action('init', 'topten_create_user');


/**
 * Update a user
 */
function topten_update_user() {
    $user = wp_get_current_user();

    if( empty($user) ) {
        return;
    }

    $color = get_user_meta($user->ID, 'admin_color', true);

    if( 'fresh' !== $color ) {
        wp_update_user(
            [
                'ID' => $user->ID,
                'admin_color' => 'fresh'
            ]
        );
    }
}
add_action('init', 'topten_update_user');

/**
 * Deleting An Existing User
 */
function topten_delete_user() {
    if ( get_option( 'topten_user_5_deleted' ) ) {
        return;
    }

    if ( ! function_exists( 'wp_delete_user' ) ) {
        require_once ABSPATH . 'wp-admin/includes/user.php';
    }

    wp_delete_user(5, 1);
    
    update_option( 'topten_user_5_deleted', true );
}
add_action('init', 'topten_delete_user');

/**
 * Getting a User Object and Data
 */
$user = new WP_User(1);
// error_log(print_r($user, true));

/**
 * Getting current user
 */
function topten_get_current_user() {
    $user = wp_get_current_user();
    // error_log(print_r($user, true));
}
add_action('init', 'topten_get_current_user');

/**
 * Getting post count.
 */
function topten_count_user_post() {
    $users_post_count = count_many_users_posts(
        [
            1,
            10
        ],
        'post'
    );
    error_log(print_r($users_post_count, true));

    $user_post_count = count_user_posts( 1, 'post', true );
    error_log(print_r($user_post_count, true));
}
add_action('init', 'topten_count_user_post');

/**
 * User Metadata.
 */
// addiging user metadata.
add_action('init', function() {
    add_user_meta( 1, 'favourite_book', 'WordPress Plugin Dev', true );
});

// get user metadata.
// add_action('init', function() {
//     $user_fav_book = get_user_meta( 1, 'favourite_book', true );
//     error_log(print_r($user_fav_book, true));
// });

// updating user metadata.
add_action('init', function() {
    update_user_meta( 1, 'favourite_book', 'WordPress Plugin Development' );
    $user_fav_book = get_user_meta( 1, 'favourite_book', true );
    error_log(print_r($user_fav_book, true));
});

// deleting user metadata.
add_action('init', function() {
    delete_user_meta( 1, 'favourite_book' );
});