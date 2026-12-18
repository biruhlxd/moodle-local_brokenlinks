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

namespace local_brokenlinks;

use local_brokenlinks\hook\course_exclusions;
use local_brokenlinks\local\scan_manager;

/**
 * Tests for courses other plugins leave out of "Check all courses".
 *
 * @package    local_brokenlinks
 * @copyright  2026 Biruh Alemnew <biruh@biruh.org>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(scan_manager::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(course_exclusions::class)]
final class course_exclusions_test extends \advanced_testcase {
    public function test_every_course_without_exclusions(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();

        $this->assertSame([(int)SITEID, (int)$course->id], scan_manager::included_course_ids());
        $this->assertSame([(int)$course->id], scan_manager::included_course_ids(false));
        $this->assertFalse(scan_manager::is_excluded((int)$course->id));
    }

    public function test_courses_left_out_by_other_plugins(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $kept = $generator->create_course();
        $hidden = $generator->create_course(['visible' => 0]);
        $chosen = $generator->create_course();

        $this->redirectHook(course_exclusions::class, function (course_exclusions $hook) use ($chosen): void {
            $hook->add_condition("{$hook->alias}.visible = 1");
            $hook->add_condition("{$hook->alias}.id <> :testchosen", ['testchosen' => $chosen->id]);
        });

        // The site home is never left out, though it is not visible in the course table's sense.
        $DB->set_field('course', 'visible', 0, ['id' => SITEID]);
        $this->assertSame([(int)SITEID, (int)$kept->id], scan_manager::included_course_ids());
        $this->assertSame([(int)$kept->id], scan_manager::included_course_ids(false));
        $this->assertTrue(scan_manager::is_excluded((int)$hidden->id));
        $this->assertTrue(scan_manager::is_excluded((int)$chosen->id));
        $this->assertFalse(scan_manager::is_excluded((int)$kept->id));

        $this->assertSame(2, scan_manager::queue_all());
        $queued = $DB->get_fieldset_sql('SELECT courseid FROM {local_brokenlinks_scan} ORDER BY courseid');
        $this->assertEquals([(int)SITEID, $kept->id], $queued);
    }
}
