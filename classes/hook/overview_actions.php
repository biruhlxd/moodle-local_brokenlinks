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
 * Lets other plugins add links at the top of the site overview of broken links, below "Links outside courses".
 *
 * @package    local_brokenlinks
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\core\attribute\label('Add links at the top of the site overview of broken links.')]
#[\core\attribute\tags('local_brokenlinks')]
final class overview_actions {
    /** @var string[] HTML of the links added so far. */
    private array $actions = [];

    /**
     * Add a link or button. The HTML is output as it is, so it must be safe.
     *
     * @param string $html
     */
    public function add_action(string $html): void {
        $this->actions[] = $html;
    }

    /**
     * The links added.
     *
     * @return string[]
     */
    public function get_actions(): array {
        return $this->actions;
    }
}
