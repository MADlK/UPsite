By<?php
function up_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus([
        'main' => 'Главное меню',
    ]);
}
add_action('after_setup_theme', 'up_theme_setup');

function up_theme_scripts() {
    $theme_uri = get_template_directory_uri();

    // Основные стили
    wp_enqueue_style('up-theme-main', $theme_uri . '/css/main.css');
    wp_enqueue_style('up-theme-responsive', $theme_uri . '/css/responsive.css', ['up-theme-main']);

    // Подключение стилей для конкретных страниц
    if (is_front_page() || is_home()) {
        wp_enqueue_style('up-theme-home', $theme_uri . '/css/home.css', ['up-theme-main']);
    } elseif (is_single()) {
        wp_enqueue_style('up-theme-single', $theme_uri . '/css/single.css', ['up-theme-main']);
    } elseif (is_page()) {
        wp_enqueue_style('up-theme-page', $theme_uri . '/css/page.css', ['up-theme-main']);
    }

    // Скрипты
    wp_enqueue_script('up-theme-main', $theme_uri . '/js/main.js', [], null, true);
}
add_action('wp_enqueue_scripts', 'up_theme_scripts');
?>