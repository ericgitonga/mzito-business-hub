<?php
declare(strict_types=1);

namespace MzitoBusinessHub\Config;

/**
 * Mzito Business Hub — BCom Entrepreneurship (Mzito Case Study) Cohort & Vetting Configuration.
 *
 * Scoped specifically to businesses owned by BCom Entrepreneurship students affiliated with the
 * Mzito Case Study.
 *
 * Prototype mode (default, MBH_VETTING_MODE=prototype):
 *   - Requires Cohort / Expected Graduation Year (1990 to current year + 6) and
 *     Mzito Case Study Group / Class Stream or Referee Name.
 *   - Cohort / Academic Level defaults to 'MZITO' if omitted; Student / Admission Number is optional.
 *
 * Strict mode (future client upgrade, MBH_VETTING_MODE=strict):
 *   - Requires a specific BCom Entrepreneurship cohort level (Year 1–4 or Graduate/Alumni),
 *     Cohort / Expected Graduation Year, and Student / Admission Number.
 *
 * Kenya DPA 2019 Zero-Retention Invariant:
 *   Vetting fields live strictly in `business_vetting_queue` while pending and are hard-deleted
 *   on approval or rejection. Only the chosen public cohort badge (`school_badge`) is published.
 */
final class CohortConfig
{
    public const FOUNDING_YEAR = 1990;
    public const FUTURE_YEAR_HORIZON = 6;
    public const DEFAULT_SCHOOL = 'MZITO';
    public const SITE_DESCRIPTION = 'Businesses owned by BCom Entrepreneurship students affiliated with the Mzito Case Study.';
    public const CASE_STUDY_TITLE = "JM's SME and JW's company embark on a global Sustainability journey with Mzito";

    /** @var list<string> */
    public const CASE_STUDY_THEMES = [
        'Sustainability',
        '17 Sustainable Development Goals (SDGs)',
        'Creating Shared Value (CSV)',
        'Supply Chain & SME Capacity Building',
    ];

    /** @var array<string, string> */
    public const SCHOOLS = [
        'MZITO'     => 'Mzito Case Study (BCom Entrepreneurship)',
        'BCOM-Y1'   => 'BCom Entrepreneurship — Year 1',
        'BCOM-Y2'   => 'BCom Entrepreneurship — Year 2',
        'BCOM-Y3'   => 'BCom Entrepreneurship — Year 3',
        'BCOM-Y4'   => 'BCom Entrepreneurship — Year 4',
        'BCOM-ALUM' => 'BCom Entrepreneurship — Graduate / Alumni',
    ];

    /** @var array<string, string> */
    public const BADGE_LABELS = [
        'MZITO'     => 'Mzito Cohort',
        'BCOM-Y1'   => 'BCom Yr 1',
        'BCOM-Y2'   => 'BCom Yr 2',
        'BCOM-Y3'   => 'BCom Yr 3',
        'BCOM-Y4'   => 'BCom Yr 4',
        'BCOM-ALUM' => 'BCom Alumni',
    ];

    /** @var list<string> */
    public const SUGGESTED_CHAPTERS = [
        'Mzito Case Study — Group 1',
        'Mzito Case Study — Group 2',
        'Mzito Case Study — Group 3',
        'BCom Entrepreneurship Class Cohort',
        'BCom Entrepreneurship Venture Lab',
        'Referred by Course Lecturer / Faculty Mentor',
        'Referred by Fellow Mzito Student Founder',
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

    public static function maxGraduationYear(): int
    {
        return (int)date('Y') + self::FUTURE_YEAR_HORIZON;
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
        return $year >= self::FOUNDING_YEAR && $year <= self::maxGraduationYear();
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
                $errors[] = 'Please select your BCom Entrepreneurship cohort level (Year 1–4 or Graduate/Alumni).';
            }
        } elseif ($codeNorm !== '' && !self::isValidSchoolCode($codeNorm)) {
            $errors[] = 'Please select a valid BCom Entrepreneurship / Mzito Case Study cohort option.';
        }

        if (!$strict && !self::isValidCohortOrReferee($cohortOrReferee)) {
            $errors[] = 'Please provide your Mzito Case Study Group, Class Stream, or Referee Name (2 to 120 characters).';
        } elseif ($strict && $cohortOrReferee !== '' && mb_strlen(trim($cohortOrReferee)) > 120) {
            $errors[] = 'Mzito Case Study Group / Class Stream or Referee Name must be 120 characters or fewer.';
        }

        $maxYear = self::maxGraduationYear();
        if (!self::isValidGraduationYear($graduationYear)) {
            $errors[] = "Please enter a valid Cohort / Expected Graduation Year (between " . self::FOUNDING_YEAR . " and {$maxYear}).";
        }

        $numClean = trim($studentNumber);
        if ($strict && $numClean === '') {
            $errors[] = 'Please enter your Student / Admission Number for strict verification.';
        } elseif ($numClean !== '' && mb_strlen($numClean) > 60) {
            $errors[] = 'Student / Admission Number must be 60 characters or fewer.';
        }

        return $errors;
    }
}
