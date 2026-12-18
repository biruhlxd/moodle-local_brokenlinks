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
 * Lets other plugins say where inside a SCORM package a reported link is, such as the Rise lesson and block, and give a
 * page that opens the package there.
 *
 * The scan stores the place as JSON in the link's place field, see local_brokenlinks\local\package_places. Plugins that
 * record links in content of their own, see {@see course_scanned}, can also name the content and the field it is in.
 *
 * @package    local_brokenlinks
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\core\attribute\label('Say where inside a SCORM package a reported link is, and give a page that opens it there.')]
#[\core\attribute\tags('local_brokenlinks')]
final class link_place {
    /** @var string Where inside the package the link is, or ''. */
    private string $description = '';

    /** @var string A page that opens the package there, or ''. */
    private string $previewurl = '';

    /** @var array|null Where the link is instead of the course, section or activity: [name, URL or ''], or null. */
    private ?array $source = null;

    /** @var string|null The field or file the link is in instead of the one recorded, or null. */
    private ?string $location = null;

    /**
     * Constructor.
     *
     * @param \stdClass $link A local_brokenlinks_link record, or a record with its fields.
     * @param \cm_info|null $cm The activity the link is in.
     */
    public function __construct(
        /** @var \stdClass */
        public readonly \stdClass $link,
        /** @var \cm_info|null */
        public readonly ?\cm_info $cm,
    ) {
    }

    /**
     * Set the place.
     *
     * @param string $description Plain text, such as "Lesson 4: Safety basics, block 12".
     * @param string $previewurl A page that opens the package there, or ''.
     */
    public function set_place(string $description, string $previewurl = ''): void {
        $this->description = $description;
        $this->previewurl = $previewurl;
    }

    /**
     * Where inside the package the link is.
     *
     * @return string Plain text, or ''.
     */
    public function get_description(): string {
        return $this->description;
    }

    /**
     * A page that opens the package there.
     *
     * @return string
     */
    public function get_previewurl(): string {
        return $this->previewurl;
    }

    /**
     * Say where the link is, instead of the course, section or activity it was recorded in.
     *
     * @param string $where Plain text, such as "Content bank: Safety quiz".
     * @param string $whereurl A page showing it, or ''.
     */
    public function set_source(string $where, string $whereurl = ''): void {
        $this->source = [$where, $whereurl];
    }

    /**
     * Where the link is, if set.
     *
     * @return array|null [name, URL or ''], or null.
     */
    public function get_source(): ?array {
        return $this->source;
    }

    /**
     * Name the field or file the link is in, such as "H5P content".
     *
     * @param string $location Plain text.
     */
    public function set_location(string $location): void {
        $this->location = $location;
    }

    /**
     * The field or file the link is in, if set.
     *
     * @return string|null
     */
    public function get_location(): ?string {
        return $this->location;
    }
}
