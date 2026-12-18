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
 * Lets other plugins check more of an activity while a course is scanned, and leave out the text columns of the
 * activity's table that they check themselves.
 *
 * Called before the activity's text columns are checked. Links are checked with $hook->scanner->scan_html() or
 * $hook->scanner->check_link($hook->source + ['location' => ...], $url, $text).
 *
 * @package    local_brokenlinks
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\core\attribute\label('Check more of an activity while a course is scanned.')]
#[\core\attribute\tags('local_brokenlinks')]
final class activity_scanned {
    /** @var string[] Text columns other plugins check themselves. */
    private array $skipped = [];

    /**
     * Constructor.
     *
     * @param course_scanner $scanner The scan, to check links and record problems with.
     * @param \cm_info $cm The activity.
     * @param \stdClass $record Its record in the activity's table.
     * @param array $source Where problems in this activity are reported: sourcetype, cmid, contextid and component.
     */
    public function __construct(
        /** @var course_scanner */
        public readonly course_scanner $scanner,
        /** @var \cm_info */
        public readonly \cm_info $cm,
        /** @var \stdClass */
        public readonly \stdClass $record,
        /** @var array */
        public readonly array $source,
    ) {
    }

    /**
     * Leave a text column of the activity's table out of the check, as it is checked by the caller.
     *
     * @param string $column
     */
    public function skip_column(string $column): void {
        $this->skipped[] = $column;
    }

    /**
     * The text columns left out.
     *
     * @return string[]
     */
    public function get_skipped_columns(): array {
        return $this->skipped;
    }
}
