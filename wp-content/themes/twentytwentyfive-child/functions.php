<?php
// Enqueue parent theme styles
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
});

// Shortcode to display current server hostname and IP (great for testing Load Balancer in Step 9)
add_shortcode( 'server_info', function() {
    $hostname = esc_html( gethostname() );
    $server_ip = isset( $_SERVER['SERVER_ADDR'] ) ? esc_html( $_SERVER['SERVER_ADDR'] ) : 'Local';
    return "<div style='padding:12px; background:#f4f6f8; border-left:4px solid #0073aa; margin:16px 0;'>
                <strong>Auto-Deployed Instance:</strong> {$hostname} ({$server_ip})
            </div>";
});

// Shortcode to display PHP and WordPress versions
add_shortcode( 'site_env', function() {
    $php_ver = esc_html( phpversion() );
    $wp_ver  = esc_html( get_bloginfo( 'version' ) );
    return "<p><strong>Environment:</strong> WordPress {$wp_ver} | PHP {$php_ver}</p>";
});
