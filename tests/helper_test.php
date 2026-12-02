<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Tool Skills - PHPUnit tests for the helper class.
 *
 * @package   tool_skills
 * @copyright 2023 bdecent GmbH <https://bdecent.de>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_skills;

/**
 * Unit tests for \tool_skills\helper.
 *
 * @covers \tool_skills\helper
 */
final class helper_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);
    }

    /**
     * Create the DB fixtures needed by most tests.
     *
     * @param int $points
     * @return int
     */
    private function create_skill(int $points = 0): int {
        global $DB;
        static $n = 0;
        $n++;
        return $DB->insert_record('tool_skills', (object)[
            'name'         => 'Skill ' . $n,
            'identitykey'  => 'hsk' . $n,
            'description'  => '',
            'status'       => 1,
            'categories'   => '[]',
            'learningtime' => '',
            'levelscount'  => 0,
            'archived'     => 0,
            'timearchived' => 0,
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Insert a level for the given skill and return its id.
     *
     * @param int $skillid
     * @param int $points
     * @return int
     */
    private function create_level(int $skillid, int $points): int {
        global $DB;
        return $DB->insert_record('tool_skills_levels', (object)[
            'skill'        => $skillid,
            'name'         => 'L' . $points,
            'points'       => $points,
            'status'       => 1,
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Insert a userpoints record for the given skill and user.
     *
     * @param int $skillid
     * @param int $userid
     * @param int $points
     */
    private function insert_userpoints(int $skillid, int $userid, int $points): void {
        global $DB;
        $DB->insert_record('tool_skills_userpoints', (object)[
            'skill'        => $skillid,
            'userid'       => $userid,
            'points'       => $points,
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Assign a skill (with one level) to a course and return the tool_skills_courses id.
     *
     * @param int $courseid
     * @param int $skillid
     * @param int $levelpoints
     * @return int
     */
    private function create_courseskill(int $courseid, int $skillid, int $levelpoints): int {
        global $DB;
        $levelid = $this->create_level($skillid, $levelpoints);
        return $DB->insert_record('tool_skills_courses', (object)[
            'courseid'       => $courseid,
            'skill'          => $skillid,
            'status'         => 1,
            'uponcompletion' => skills::COMPLETIONFORCELEVEL,
            'points'         => 0,
            'level'          => $levelid,
            'timemodified'   => time(),
        ]);
    }

    /**
     * Test get_skills_list() returns all skills as skills instances.
     */
    public function test_get_skills_list_returns_all_skills(): void {
        $this->create_skill();
        $this->create_skill();
        $this->create_skill();

        $list = helper::get_skills_list();
        $this->assertCount(3, $list);
        foreach ($list as $skill) {
            $this->assertInstanceOf(skills::class, $skill);
        }
    }

    /**
     * Test get_user_completedskills() returns skills the user has fully completed (100%).
     */
    public function test_get_user_completedskills_returns_completed_skills(): void {
        $user    = $this->getDataGenerator()->create_user();
        // The helper only considers skills from courses the user is enrolled in.
        $course  = $this->getDataGenerator()->create_course();
        $this->getDataGenerator()->enrol_user($user->id, $course->id);
        $skillid = $this->create_skill();
        $this->create_courseskill($course->id, $skillid, 100); // Skill assigned to the course; max level = 100 pts.
        $this->insert_userpoints($skillid, $user->id, 100);

        $result = helper::get_user_completedskills($user->id);
        $this->assertNotEmpty($result);
        // Loose comparison: skill ids come back from the DB as strings.
        $this->assertContainsEquals($skillid, $result);
    }

    /**
     * Test get_user_completedskills() excludes skills where the user has not reached 100%.
     */
    public function test_get_user_completedskills_excludes_incomplete(): void {
        $user    = $this->getDataGenerator()->create_user();
        $course  = $this->getDataGenerator()->create_course();
        $this->getDataGenerator()->enrol_user($user->id, $course->id);
        $skillid = $this->create_skill();
        $this->create_courseskill($course->id, $skillid, 100); // Max level = 100 pts.
        $this->insert_userpoints($skillid, $user->id, 50); // Only 50%.

        $result = helper::get_user_completedskills($user->id);
        $this->assertEmpty($result);
    }

    /**
     * Test get_courses_skill_points() sums max level points across all given courses.
     */
    public function test_get_courses_skill_points_sums_correctly(): void {
        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();
        $skill1  = $this->create_skill();
        $skill2  = $this->create_skill();

        $this->create_courseskill($course1->id, $skill1, 100);
        $this->create_courseskill($course2->id, $skill2, 50);

        $total = helper::get_courses_skill_points([$course1->id, $course2->id]);
        $this->assertEquals(150, $total);
    }

    /**
     * A learning time is shown in the unit it was entered in, not split into days and hours.
     *
     * @dataProvider learning_time_provider
     * @param int $seconds
     * @param string $expected
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('learning_time_provider')]
    public function test_format_learning_time(int $seconds, string $expected): void {
        $this->assertSame($expected, helper::format_learning_time($seconds));
    }

    /**
     * Learning times and how they are shown.
     *
     * @return array
     */
    public static function learning_time_provider(): array {
        return [
            'hours that are not whole days' => [40 * HOURSECS, '40 hours'],
            'whole days' => [90 * DAYSECS, '90 days'],
            'whole weeks' => [2 * WEEKSECS, '2 weeks'],
            'minutes' => [45 * MINSECS, '45 minutes'],
            'one hour' => [HOURSECS, '1 hour'],
            'seconds' => [90, '1 min 30 secs'],
        ];
    }

    /**
     * The activities and sections restricted by a skill, also in nested restriction sets, per course (SKI-241).
     */
    public function test_get_skill_restrictions(): void {
        global $DB;
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $course = $gen->create_course(['numsections' => 2]);
        $other = $gen->create_course();
        $condition = fn(int $skillid) => ['type' => 'skills', 'skill' => $skillid, 'ct' => 1, 'points' => 10];
        $tree = fn(array $conditions) => json_encode([
            'op' => '&', 'c' => $conditions, 'showc' => array_fill(0, count($conditions), true),
        ]);

        $direct = $gen->create_module('page', ['course' => $course->id, 'name' => 'Direct']);
        $nested = $gen->create_module('page', ['course' => $course->id, 'name' => 'Nested']);
        $otherskill = $gen->create_module('page', ['course' => $course->id, 'name' => 'Other skill']);
        $elsewhere = $gen->create_module('page', ['course' => $other->id, 'name' => 'Elsewhere']);
        $DB->set_field('course_modules', 'availability', $tree([$condition(5)]), ['id' => $direct->cmid]);
        $DB->set_field('course_modules', 'availability', $tree([
            ['type' => 'date', 'd' => '>=', 't' => 1],
            ['op' => '|', 'c' => [['type' => 'date', 'd' => '<', 't' => 2], $condition(5)]],
        ]), ['id' => $nested->cmid]);
        $DB->set_field('course_modules', 'availability', $tree([$condition(6)]), ['id' => $otherskill->cmid]);
        $DB->set_field('course_modules', 'availability', $tree([$condition(5)]), ['id' => $elsewhere->cmid]);
        $DB->set_field('course_sections', 'availability', $tree([$condition(5)]), ['course' => $course->id, 'section' => 2]);
        rebuild_course_cache($course->id, true);
        rebuild_course_cache($other->id, true);

        $names = fn(array $items) => array_map(fn($item) => $item->name, $items);
        $incourse = helper::get_skill_restrictions(0, $course->id);
        $this->assertEquals([5, 6], array_keys($incourse));
        $this->assertSame(['Direct', 'Nested', get_section_name($course->id, 2)], $names($incourse[5]));
        $this->assertSame(['Other skill'], $names($incourse[6]));

        $sitewide = helper::get_skill_restrictions(5);
        $this->assertEquals([5], array_keys($sitewide));
        $this->assertCount(4, $sitewide[5]);
        $this->assertEquals([$course->id, $other->id], array_values(array_unique(array_column($sitewide[5], 'courseid'))));
        $this->assertSame([], helper::get_skill_restrictions(7));
    }
}
