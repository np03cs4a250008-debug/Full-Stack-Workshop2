<?php

// Formats a number as "6 weeks" or "2 week"
function formatDuration($weeks) {
  return $weeks === 2 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Builds the "Title (Length)" list
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
}

// Adds up all the course lengths (e.g. "8 weeks" -> 8)
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}