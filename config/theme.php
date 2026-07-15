<?php
// config/theme.php
// GLOBAL THEME FILE - Changing this updates the entire UI

$theme = [
    'primary' => '#047857', // Emerald 700 - Wealth & Stability
    'secondary' => '#020617', // Slate 950 - Deep Luxury Black
    'background' => '#fcfdfc', // Porcelain White
    'sidebar' => '#0f172a', // Slate 900
    'text' => '#1e293b', // Slate 800
    'light_text' => '#e2e8f0',
    'accent' => '#d97706', // Amber 600 - Gold/Prestige
    'font_family' => "'Outfit', 'Playfair Display', sans-serif" // Added Playfair for luxury
];

/**
 * Function to output CSS variables based on the theme
 */
function get_theme_css($theme)
{
    $css = ":root {\n";
    foreach ($theme as $key => $value) {
        $css .= "  --$key: $value;\n";
    }
    $css .= "}";
    return $css;
}
