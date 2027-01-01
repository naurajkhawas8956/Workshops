<?php

// Takes a number of weeks and returns text like "6 weeks" or "1 week".
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses that match one level (for example "Beginner").
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Builds a list of text lines in the format "Title (Length)".
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration((int) $course["category"]["Length"]) . ")",
    $courses
  );
}

// Adds up the length of all courses and returns one number.
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}

// Returns the image path for a course card: an uploaded file, a bundled image or a default image.
function courseImageSrc($image) {
  if (empty($image)) {
    return "images/course-web.svg";
  }
  if (str_starts_with($image, "images/")) {
    return $image;
  }
  return "uploads/" . rawurlencode($image);
}
