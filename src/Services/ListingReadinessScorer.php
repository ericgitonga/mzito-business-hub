<?php
declare(strict_types=1);

namespace MzitoBusinessHub\Services;

/**
 * Deterministic Buyer-Trust & Listing Readiness Scorer (#15).
 *
 * Evaluates strictly public business profile completeness (0–100) locally in PHP
 * with zero external API calls and zero natural-person profiling, coaching
 * BCom Entrepreneurship student founders on concrete actions that convert buyers.
 */
final class ListingReadinessScorer
{
    /**
     * Evaluate a business listing record and return a deterministic 0–100 score + action checklist.
     *
     * @param array<string, mixed> $biz
     * @return array{
     *     score: int,
     *     tier: string,
     *     tier_color: string,
     *     completed_count: int,
     *     total_checks: int,
     *     next_actions: list<string>
     * }
     */
    public static function evaluate(array $biz): array
    {
        $score = 0;
        $completed = 0;
        $nextActions = [];

        // 1. Clear tagline & descriptive overview (20 pts)
        $tagline = trim((string)($biz['tagline'] ?? ''));
        $desc = trim((string)($biz['description'] ?? ''));
        if (mb_strlen($tagline) >= 12 && mb_strlen($desc) >= 40) {
            $score += 20;
            $completed++;
        } elseif ($tagline !== '') {
            $score += 10;
            $nextActions[] = 'Expand your business description (40+ chars) so buyers know exactly what you deliver';
        } else {
            $nextActions[] = 'Add a clear tagline and business description';
        }

        // 2. Authentic business photography (20 pts)
        $photos = [];
        if (isset($biz['photos']) && is_array($biz['photos'])) {
            $photos = $biz['photos'];
        } elseif (!empty($biz['photos_json']) && is_string($biz['photos_json'])) {
            $photos = PhotoUploader::decodePhotosJson($biz['photos_json']);
        }
        $photoCount = count($photos);
        if ($photoCount >= 2) {
            $score += 20;
            $completed++;
        } elseif ($photoCount === 1) {
            $score += 10;
            $nextActions[] = 'Upload at least 1 more product or service photo (2+ photos build buyer trust)';
        } else {
            $nextActions[] = 'Upload 2+ real product, team, or premises photos';
        }

        // 3. Operating hours configured (15 pts)
        $hoursRaw = trim((string)($biz['operating_hours_json'] ?? ''));
        $hoursDecoded = $hoursRaw !== '' ? json_decode($hoursRaw, true) : null;
        if (is_array($hoursDecoded) && !empty($hoursDecoded)) {
            $score += 15;
            $completed++;
        } else {
            $nextActions[] = 'Set operating hours so your venture appears under the Open Now filter';
        }

        // 4. Location pin or Online service mode (15 pts)
        $mode = strtolower(trim((string)($biz['service_mode'] ?? 'physical')));
        $hasCoords = isset($biz['latitude'], $biz['longitude']) && $biz['latitude'] !== null && $biz['longitude'] !== null && $biz['latitude'] !== '' && $biz['longitude'] !== '';
        if ($hasCoords || $mode === 'online') {
            $score += 15;
            $completed++;
        } else {
            $nextActions[] = 'Add a Google Maps link or pin so nearby buyers find you on the map';
        }

        // 5. Multi-channel direct contact (WhatsApp + Email or Website) (15 pts)
        $hasWa = trim((string)($biz['whatsapp_number'] ?? '')) !== '';
        $hasEmailOrWeb = trim((string)($biz['email_public'] ?? '')) !== '' || trim((string)($biz['website_url'] ?? '')) !== '';
        if ($hasWa && $hasEmailOrWeb) {
            $score += 15;
            $completed++;
        } else {
            $nextActions[] = 'Add both WhatsApp and a public email or website link for faster inquiries';
        }

        // 6. Direct appointment/consultation booking enabled (15 pts)
        $bookable = !empty($biz['booking_enabled']) || trim((string)($biz['booking_url'] ?? '')) !== '';
        if ($bookable) {
            $score += 15;
            $completed++;
        } else {
            $nextActions[] = 'Enable direct booking or add a scheduling link to capture leads automatically';
        }

        if ($score >= 85) {
            $tier = 'Launch Ready';
            $tierColor = '#065F46';
        } elseif ($score >= 60) {
            $tier = 'Growing';
            $tierColor = '#1E3A8A';
        } else {
            $tier = 'Needs Attention';
            $tierColor = '#92400E';
        }

        return [
            'score' => $score,
            'tier' => $tier,
            'tier_color' => $tierColor,
            'completed_count' => $completed,
            'total_checks' => 6,
            'next_actions' => $nextActions,
        ];
    }

    /**
     * Render a compact, accessible readiness strip for the Owner Portal (/owner/index.php).
     *
     * @param int $businessId
     * @param array<string, mixed> $biz
     */
    public static function renderOwnerReadinessHtml(int $businessId, array $biz): string
    {
        $res = self::evaluate($biz);
        $score = (int)$res['score'];
        $tier = htmlspecialchars($res['tier'], ENT_QUOTES, 'UTF-8');
        $tierColor = htmlspecialchars($res['tier_color'], ENT_QUOTES, 'UTF-8');
        $barFill = $score >= 85 ? '#059669' : ($score >= 60 ? '#1D4ED8' : '#D97706');
        $editHref = '/owner/edit-business.php?id=' . $businessId;

        $hintHtml = '';
        if (!empty($res['next_actions'])) {
            $topHint = htmlspecialchars($res['next_actions'][0], ENT_QUOTES, 'UTF-8');
            $hintHtml = '<div style="margin-top:0.35rem;font-size:0.76rem;color:#374151;">'
                . 'Next step: ' . $topHint
                . ' &mdash; <a href="' . $editHref . '" style="color:#1D4ED8;font-weight:700;text-decoration:underline;">Improve listing</a>'
                . '</div>';
        } else {
            $hintHtml = '<div style="margin-top:0.35rem;font-size:0.76rem;color:#065F46;font-weight:600;">All 6 buyer-trust readiness checks complete.</div>';
        }

        return '<div data-testid="owner-readiness-card" data-readiness-score="' . $score . '" style="margin-top:0.6rem;padding:0.6rem 0.75rem;background:#F8FAFC;border:1px solid #BFDBFE;border-radius:8px;max-width:560px;">'
            . '<div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;font-size:0.78rem;font-weight:700;">'
            . '<span style="color:#1E3A8A;">Listing Readiness: ' . $score . '/100</span>'
            . '<span style="color:' . $tierColor . ';">' . $tier . ' (' . (int)$res['completed_count'] . '/' . (int)$res['total_checks'] . ')</span>'
            . '</div>'
            . '<div style="margin-top:0.35rem;height:6px;background:#DBEAFE;border-radius:999px;overflow:hidden;">'
            . '<div style="width:' . $score . '%;height:100%;background:' . $barFill . ';border-radius:999px;"></div>'
            . '</div>'
            . $hintHtml
            . '</div>';
    }
}
