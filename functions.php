<?php
// Funcție pentru încărcarea stilului temei
function usm_theme_enqueue_styles() {
    // Încarcă fișierul style.css din tema curentă
    wp_enqueue_style('usm-style', get_stylesheet_uri());
}

// Atașează funcția la acțiunea 'wp_enqueue_scripts'
add_action('wp_enqueue_scripts', 'usm_theme_enqueue_styles');