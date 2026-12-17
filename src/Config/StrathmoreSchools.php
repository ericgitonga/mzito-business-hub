<?php
declare(strict_types=1);

namespace MzitoBusinessHub\Config;

/**
 * Strathmore University Alumni Schools, Institutes & Vetting Configuration.
 *
 * Prototype mode (default, MBH_VETTING_MODE=prototype):
 *   - Requires Graduation Year / Cohort (1961–present) and Alumni Chapter / Cohort or Referee Name.
 *   - Strathmore School/Institute defaults to 'SU' (Strathmore University) if omitted; Student Number is optional.
 *
 * Strict mode (future client upgrade, MBH_VETTING_MODE=strict):
 *   - Requires a specific Strathmore School/Institute code (SBS, SCES, SLS, etc.), Graduation Year,
 *     and Student / Admission Number.
 *
 * Kenya DPA 2019 Zero-Retention Invariant:
 *   Vetting fields live strictly in `business_vetting_queue` while pending and are hard-deleted
 *   on approval or rejection. Only the chosen public affiliation badge (`school_badge`) is published.
 */
final class StrathmoreSchools
{
    public const FOUNDING_YEAR = 1961;
    public const DEFAULT_SCHOOL = 'SU';

    /** @var array<string, string> */
    public const SCHOOLS = [
        'SU'   => 'Strathmore University (General Alumni)',
        'SBS'  => 'Strathmore Business School (SBS)',
        'SCES' => 'School of Computing & Engineering Sciences (SCES)',
        'SLS'  => 'Strathmore Law School (SLS)',
        'SHSS' => 'School of Humanities & Social Sciences (SHSS)',
        'STH'  => 'School of Tourism & Hospitality (STH)',
        'SIMS' => 'Strathmore Institute of Mathematical Sciences (SIMS)',
        'SI'   => 'Strathmore Institute of Management & Technology (SI)',
        'SGS'  => 'School of Graduate Studies (SGS)',
        'SC'   => 'Strathmore College / School of Accountancy (SOA)',
    ];

    /** @var array<string, string> */
    public const BADGE_LABELS = [
        'SU'   => 'Strathmore Alumni',
        'SBS'  => 'SBS',
        'SCES' => 'SCES',
        'SLS'  => 'SLS',
        'SHSS' => 'SHSS',
        'STH'  => 'STH',
        'SIMS' => 'SIMS',
        'SI'   => 'SI',
        'SGS'  => 'SGS',
        'SC'   => 'SC / SOA',
    ];

    /** @var list<string> */
    public const SUGGESTED_CHAPTERS = [
        'Strathmore Alumni Association (SAA)',
        'SBS Executive / MBA Alumni Network',
        'SCES / FIT Tech Alumni',
        'Strathmore Law School (SLS) Alumni',
        'Strathmore College / Accountancy Alumni',
        'Class Cohort WhatsApp Group',
        'Diaspora Strathmore Alumni Chapter',
        'Referred by Fellow Strathmore Alumnus',
    ];

    public static function vettingMode(): string
    {
        $raw = strtolower(trim(Database::env('MBH_VETTING_MODE', 'prototype')));
        return $raw === 'strict' ? 'strict' : 'prototype';
    }

    public static function isStrictVetting(): bool
    {
        return self::vettingMode() === 'strict';
    }

    /** @return list<string> */
    public static function validCodes(): array
    {
        return array_keys(self::SCHOOLS);
    }

    /** @return list<string> */
    public static function specificSchoolCodes(): array
    {
        return array_values(array_filter(
            array_keys(self::SCHOOLS),
            static fn(string $c): bool => $c !== self::DEFAULT_SCHOOL
        ));
    }

    public static function isValidSchoolCode(string $code): bool
    {
        $norm = strtoupper(trim($code));
        return isset(self::SCHOOLS[$norm]);
    }

    public static function normalizeSchoolCode(string $code, bool $allowDefaultFallback = true): string
    {
        $norm = strtoupper(trim($code));
        if (isset(self::SCHOOLS[$norm])) {
            return $norm;
        }
        return $allowDefaultFallback ? self::DEFAULT_SCHOOL : '';
    }

    public static function schoolLabel(string $code): string
    {
        $norm = strtoupper(trim($code));
        return self::SCHOOLS[$norm] ?? self::SCHOOLS[self::DEFAULT_SCHOOL];
    }

    public static function badgeLabel(string $code): string
    {
        $norm = strtoupper(trim($code));
        return self::BADGE_LABELS[$norm] ?? self::BADGE_LABELS[self::DEFAULT_SCHOOL];
    }

    public static function isValidCohortOrReferee(string $value): bool
    {
        $clean = trim($value);
        $len = mb_strlen($clean);
        return $len >= 2 && $len <= 120;
    }

    public static function isValidGraduationYear(int $year): bool
    {
        $maxYear = (int)date('Y') + 1;
        return $year >= self::FOUNDING_YEAR && $year <= $maxYear;
    }

    /**
     * Validate a full vetting affiliation payload according to the active MBH_VETTING_MODE.
     *
     * @return list<string> Validation errors (empty when valid)
     */
    public static function validateVettingFields(
        string $schoolCode,
        string $cohortOrReferee,
        int $graduationYear,
        string $studentNumber = ''
    ): array {
        $errors = [];
        $strict = self::isStrictVetting();
        $codeNorm = strtoupper(trim($schoolCode));

        if ($strict) {
            if (!in_array($codeNorm, self::specificSchoolCodes(), true)) {
                $errors[] = 'Please select your Strathmore University School or Institute.';
            }
        } elseif ($codeNorm !== '' && !self::isValidSchoolCode($codeNorm)) {
            $errors[] = 'Please select a valid Strathmore University School or Institute.';
        }

        if (!$strict && !self::isValidCohortOrReferee($cohortOrReferee)) {
            $errors[] = 'Please provide your Alumni Chapter / Cohort or Referee Name (2 to 120 characters).';
        } elseif ($strict && $cohortOrReferee !== '' && mb_strlen(trim($cohortOrReferee)) > 120) {
            $errors[] = 'Alumni Chapter / Cohort or Referee Name must be 120 characters or fewer.';
        }

        $maxYear = (int)date('Y') + 1;
        if (!self::isValidGraduationYear($graduationYear)) {
            $errors[] = "Please enter a valid Graduation Year / Cohort (between " . self::FOUNDING_YEAR . " and {$maxYear}).";
        }

        $numClean = trim($studentNumber);
        if ($strict && $numClean === '') {
            $errors[] = 'Please enter your Strathmore Student / Admission Number for strict verification.';
        } elseif ($numClean !== '' && mb_strlen($numClean) > 60) {
            $errors[] = 'Student / Admission Number must be 60 characters or fewer.';
        }

        return $errors;
    }
}
