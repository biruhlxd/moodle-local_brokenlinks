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

/**
 * Lets other plugins leave courses out of "Check all courses", the scheduled check, `cli/scan.php --all` and the
 * overview, such as chosen courses or categories.
 *
 * A course left out can still be checked from its own report. The site home is never left out.
 *
 * @package    local_brokenlinks
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\core\attribute\label('Leave courses out of Check all courses, the scheduled check and the overview.')]
#[\core\attribute\tags('local_brokenlinks')]
final class course_exclusions {
    /** @var string[] Conditions added so far. */
    private array $conditions = [];

    /** @var array Their named parameters. */
    private array $params = [];

    /**
     * Constructor.
     *
     * @param string $alias Alias of the course table in the query the conditions are added to.
     */
    public function __construct(
        /** @var string */
        public readonly string $alias,
    ) {
    }

    /**
     * Add a condition a course must meet to be checked.
     *
     * @param string $sql SQL on the course table, using {@see $alias}, such as "c.visible = 1".
     * @param array $params Its named parameters; start their names with something of your own plugin's.
     */
    public function add_condition(string $sql, array $params = []): void {
        $this->conditions[] = "($sql)";
        $this->params += $params;
    }

    /**
     * The conditions added.
     *
     * @return array [string $where, or '' if there are none; array $params]
     */
    public function get_sql(): array {
        return [implode(' AND ', $this->conditions), $this->params];
    }
}
