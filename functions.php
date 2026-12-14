<?php
/**
 * functions.php
 * Reusable helper functions for EduSpace.
 * Functions only: no HTML, no data, no page output.
 */

// Formats a number of weeks as text: 1 -> "1 week", 6 -> "6 weeks"
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (e.g. "Beginner")
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Builds a list of "Title (Length)" text lines
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
        $courses
    );
}

// Adds up the length (in weeks) of all courses
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
