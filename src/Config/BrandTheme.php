<?php
declare(strict_types=1);

namespace MzitoBusinessHub\Config;

/**
 * Mzito Business Hub — Centralized Brand & Theme Token Registry (#15).
 *
 * Single source of truth for brand colours, crest monogram, logo asset path, and
 * PWA theme metadata. Currently configured to the temporary Blue & White theme
 * while awaiting the official EnAdin logo and brand colour system.
 */
final class BrandTheme
{
    public const THEME_SLUG = 'temporary-blue-white';
    public const BRAND_STATUS = 'Temporary Blue & White theme awaiting official EnAdin logo and colours';

    public const SITE_NAME = 'Mzito Business Hub';
    public const SHORT_NAME = 'Mzito Hub';
    public const CREST_TEXT = 'MBH';
    public const LOGO_PATH = ''; // Set to e.g. '/assets/img/enadin-logo.svg' when EnAdin branding arrives

    // Core Palette Tokens (Blue & White)
    public const PRIMARY_HEX = '#1D4ED8';        // Royal Blue
    public const PRIMARY_DARK_HEX = '#1E3A8A';   // Deep Navy
    public const PRIMARY_MID_HEX = '#2563EB';    // Accent Blue
    public const BORDER_ACCENT_HEX = '#93C5FD';  // Soft Blue Border
    public const SURFACE_TINT_HEX = '#EFF6FF';   // Ice Blue Tint
    public const CANVAS_HEX = '#F8FAFC';         // Clean White-Slate Canvas
    public const WHITE_HEX = '#FFFFFF';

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
            'border_accent' => self::BORDER_ACCENT_HEX,
            'surface_tint' => self::SURFACE_TINT_HEX,
            'canvas' => self::CANVAS_HEX,
            'white' => self::WHITE_HEX,
        ];
    }

    /**
     * Render CSS custom property declarations matching the active BrandTheme.
     */
    public static function cssVariablesBlock(): string
    {
        return sprintf(
            ":root {\n"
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
            self::BORDER_ACCENT_HEX,
            self::SURFACE_TINT_HEX,
            self::CANVAS_HEX,
            self::WHITE_HEX
        );
    }
}
