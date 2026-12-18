<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_brokenlinks\hook;

use local_brokenlinks\local\course_scanner;

/**
 * Lets other plugins check more of a course while it is scanned, such as content kept in files.
 *
 * Called after the course's texts, activities and blocks are checked, before slow websites are tried again.
 * Links are checked with $hook->scanner->scan_html() or $hook->scanner->check_link().
 *
 * @package    local_brokenlinks
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\core\attribute\label('Check more of a course while it is scanned.')]
#[\core\attribute\tags('local_brokenlinks')]
final class course_scanned {
    /**
     * Constructor.
     *
     * @param course_scanner $scanner The scan, to check links and record problems with.
     * @param \stdClass $course The course; the site home stands for the whole site.
     */
    public function __construct(
        /** @var course_scanner */
        public readonly course_scanner $scanner,
        /** @var \stdClass */
        public readonly \stdClass $course,
    ) {
    }
}
