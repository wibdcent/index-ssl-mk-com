<?php
/**
 * Site meta information container with description generator.
 *
 * This module provides a structured way to store website metadata
 * and produce a short, configurable description string.
 */

/**
 * Holds an array of site metadata records.
 * Each record is an associative array with keys: title, url, keywords, description.
 *
 * @var array<int, array<string, string>>
 */
$siteMetaRecords = [
    [
        'title'       => 'MK Sports Center',
        'url'         => 'https://index-ssl-mk.com',
        'keywords'    => 'mk体育, sports, live scores',
        'description' => 'Comprehensive sports coverage and real-time updates.',
    ],
    [
        'title'       => 'MK Sports Blog',
        'url'         => 'https://index-ssl-mk.com/blog',
        'keywords'    => 'mk体育, analysis, expert tips',
        'description' => 'In-depth sports analysis and expert opinions.',
    ],
    [
        'title'       => 'MK Sports Community',
        'url'         => 'https://index-ssl-mk.com/community',
        'keywords'    => 'mk体育, forums, discussion',
        'description' => 'Join the mk sports community for lively debates.',
    ],
];

/**
 * Generate a short, SEO-friendly description text from a site meta record.
 *
 * The description is built by concatenating the title, a dash, and the first
 * three keywords. If the resulting string exceeds a maximum length, it is
 * truncated and appended with an ellipsis.
 *
 * @param array<string, string> $meta An associative array with 'title', 'keywords', 'description'.
 * @param int $maxLength Maximum allowed length of the generated string (default: 120).
 * @return string Generated description text.
 */
function generateShortDescription(array $meta, int $maxLength = 120): string
{
    $title = $meta['title'] ?? '';
    $keywords = $meta['keywords'] ?? '';
    $description = $meta['description'] ?? '';

    // Split keywords by comma and trim whitespace.
    $keywordList = array_map('trim', explode(',', $keywords));

    // Take first three keywords if available.
    $relevantKeywords = array_slice($keywordList, 0, 3);
    $keywordString = implode(', ', $relevantKeywords);

    // Build the description string.
    $shortDesc = $title;
    if ($keywordString !== '') {
        $shortDesc .= ' - ' . $keywordString;
    }

    // If the description is still too short, append the original description.
    if (mb_strlen($shortDesc) < $maxLength && $description !== '') {
        $appendLength = $maxLength - mb_strlen($shortDesc) - 3; // account for ' - '
        if ($appendLength > 10) {
            $truncatedDesc = mb_substr($description, 0, $appendLength);
            $shortDesc .= ' - ' . $truncatedDesc;
        }
    }

    // Final truncation to max length.
    if (mb_strlen($shortDesc) > $maxLength) {
        $shortDesc = mb_substr($shortDesc, 0, $maxLength - 3) . '...';
    }

    return $shortDesc;
}

/**
 * Generate a simple HTML snippet that displays meta information.
 *
 * @param array<string, string> $meta A single site meta record.
 * @return string HTML string with escaped values.
 */
function renderMetaHtml(array $meta): string
{
    $escapedTitle = htmlspecialchars($meta['title'] ?? '', ENT_QUOTES, 'UTF-8');
    $escapedUrl = htmlspecialchars($meta['url'] ?? '', ENT_QUOTES, 'UTF-8');
    $shortDesc = generateShortDescription($meta);

    $html = '<div class="site-meta">';
    $html .= '<h2><a href="' . $escapedUrl . '">' . $escapedTitle . '</a></h2>';
    $html .= '<p>' . htmlspecialchars($shortDesc, ENT_QUOTES, 'UTF-8') . '</p>';
    $html .= '</div>';

    return $html;
}

// --- Example usage ---
foreach ($siteMetaRecords as $record) {
    echo renderMetaHtml($record) . "\n";
}