<?php
declare(strict_types=1);

namespace MzitoBusinessHub\Config;

/**
 * Mzito Business Hub — Centralized EnAdin Brand & Theme Token Registry (#15).
 *
 * Single source of truth for the EnAdin 4-colour brand palette (Black, Green, Red, Blue, White),
 * crest monogram, and PWA theme metadata across views, stylesheets, manifests, and tests.
 */
final class BrandTheme
{
    public const THEME_SLUG = 'enadin';
    public const BRAND_STATUS = 'EnAdin brand colour system (Black, Green, Red, Blue & White)';

    public const SITE_NAME = 'Mzito Business Hub';
    public const SHORT_NAME = 'Mzito Hub';
    public const CREST_TEXT = 'MBH';
    public const LOGO_PATH = '';

    // Core EnAdin Palette Tokens (derived from the EnAdin brand mark: E-n-A-d-I-n)
    public const PRIMARY_HEX = '#067A3D';        // EnAdin Green (WCAG AA 5.44:1 on white)
    public const PRIMARY_DARK_HEX = '#055A2D';   // EnAdin Deep Forest Green (8.38:1 on white)
    public const PRIMARY_MID_HEX = '#0AAB56';    // EnAdin Vibrant Logo Green
    public const ACCENT_BLUE_HEX = '#0570BC';    // EnAdin Blue (5.18:1 on white)
    public const ACCENT_BLUE_DARK_HEX = '#04548F'; // EnAdin Deep Blue (7.87:1 on white)
    public const ACCENT_RED_HEX = '#DC1214';     // EnAdin Red (5.07:1 on white)
    public const ACCENT_RED_DARK_HEX = '#B50E10'; // EnAdin Deep Red (6.92:1 on white)
    public const INK_BLACK_HEX = '#111111';      // EnAdin Black
    public const BORDER_ACCENT_HEX = '#86EFAC';  // Soft EnAdin Green Border
    public const SURFACE_TINT_HEX = '#ECFDF3';   // Soft EnAdin Green Surface Tint
    public const CANVAS_HEX = '#F8FAF9';         // Clean Bright Canvas
    public const WHITE_HEX = '#FFFFFF';
    public const SPECTRUM_GRADIENT = 'linear-gradient(90deg, #111111 0%, #111111 16%, #0AAB56 16%, #0AAB56 40%, #DC1214 40%, #DC1214 60%, #0570BC 60%, #0570BC 80%, #0AAB56 80%, #0AAB56 92%, #111111 92%, #111111 100%)';

    /**
     * Export active theme tokens as an associative array for views, manifests, and tests.
     *
     * @return array<string, string>
     */
    public static function tokens(): array
    {
        return [
            'theme_slug' => self::THEME_SLUG,
            'brand_status' => self::BRAND_STATUS,
            'site_name' => self::SITE_NAME,
            'short_name' => self::SHORT_NAME,
            'crest_text' => self::CREST_TEXT,
            'logo_path' => self::LOGO_PATH,
            'primary' => self::PRIMARY_HEX,
            'primary_dark' => self::PRIMARY_DARK_HEX,
            'primary_mid' => self::PRIMARY_MID_HEX,
            'accent_blue' => self::ACCENT_BLUE_HEX,
            'accent_blue_dark' => self::ACCENT_BLUE_DARK_HEX,
            'accent_red' => self::ACCENT_RED_HEX,
            'accent_red_dark' => self::ACCENT_RED_DARK_HEX,
            'ink_black' => self::INK_BLACK_HEX,
            'border_accent' => self::BORDER_ACCENT_HEX,
            'surface_tint' => self::SURFACE_TINT_HEX,
            'canvas' => self::CANVAS_HEX,
            'white' => self::WHITE_HEX,
            'spectrum_gradient' => self::SPECTRUM_GRADIENT,
        ];
    }

    /**
     * Render CSS custom property declarations matching the active EnAdin BrandTheme.
     */
    public static function cssVariablesBlock(): string
    {
        return sprintf(
            ":root {\n"
            . "  --brand-primary: %s;\n"
            . "  --brand-primary-dark: %s;\n"
            . "  --brand-primary-mid: %s;\n"
            . "  --enadin-green: %s;\n"
            . "  --enadin-green-dark: %s;\n"
            . "  --enadin-green-bright: %s;\n"
            . "  --enadin-blue: %s;\n"
            . "  --enadin-blue-dark: %s;\n"
            . "  --enadin-red: %s;\n"
            . "  --enadin-red-dark: %s;\n"
            . "  --enadin-black: %s;\n"
            . "  --enadin-ribbon: %s;\n"
            . "  --brand-blue: %s;\n"
            . "  --brand-blue-dark: %s;\n"
            . "  --brand-blue-mid: %s;\n"
            . "  --brand-blue-border: %s;\n"
            . "  --brand-blue-soft: %s;\n"
            . "  --bg-ivory: %s;\n"
            . "  --surface: %s;\n"
            . "}\n",
            self::PRIMARY_HEX,
            self::PRIMARY_DARK_HEX,
            self::PRIMARY_MID_HEX,
            self::PRIMARY_HEX,
            self::PRIMARY_DARK_HEX,
            self::PRIMARY_MID_HEX,
            self::ACCENT_BLUE_HEX,
            self::ACCENT_BLUE_DARK_HEX,
            self::ACCENT_RED_HEX,
            self::ACCENT_RED_DARK_HEX,
            self::INK_BLACK_HEX,
            self::SPECTRUM_GRADIENT,
            self::PRIMARY_HEX,
            self::PRIMARY_DARK_HEX,
            self::PRIMARY_MID_HEX,
            self::BORDER_ACCENT_HEX,
            self::SURFACE_TINT_HEX,
            self::CANVAS_HEX,
            self::WHITE_HEX
        );
    }
}
