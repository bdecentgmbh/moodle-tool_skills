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

namespace tool_skills;

use tool_skills\output\levels_hud_rank;

/**
 * Tests of the rank in the skill of a course on the HUD of the level maps of format_levels.
 *
 * @package    tool_skills
 * @copyright  2026 bdecent gmbh <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \tool_skills\output\levels_hud_rank
 * @covers     \tool_skills\hook_callbacks
 */
final class levels_hud_rank_test extends \advanced_testcase {
    /**
     * Create a skill with two levels.
     *
     * @param string $name
     * @return int The skill id.
     */
    private function create_skill(string $name): int {
        global $DB;

        $skillid = (int) $DB->insert_record('tool_skills', (object) [
            'name' => $name, 'identitykey' => strtolower($name), 'description' => '', 'status' => 1,
            'categories' => '[]', 'learningtime' => 0, 'levelscount' => 2, 'archived' => 0, 'timearchived' => 0,
            'timecreated' => time(), 'timemodified' => time(),
        ]);
        foreach (['Cadet' => 30, 'Pilot' => 80] as $level => $points) {
            $DB->insert_record('tool_skills_levels', (object) [
                'skill' => $skillid, 'name' => $level, 'points' => $points, 'status' => 1,
                'timecreated' => time(), 'timemodified' => time(),
            ]);
        }
        return $skillid;
    }

    /**
     * Enable a skill in a course.
     *
     * @param int $courseid
     * @param int $skillid
     * @param int $points Points that course completion awards.
     * @return void
     */
    private function enable_skill(int $courseid, int $skillid, int $points): void {
        global $DB;

        $DB->insert_record('tool_skills_courses', (object) [
            'courseid' => $courseid, 'skill' => $skillid, 'status' => 1,
            'uponcompletion' => skills::COMPLETIONPOINTS, 'points' => $points, 'level' => 0, 'timemodified' => time(),
        ]);
    }

    /**
     * Export the rank of the current user in a course.
     *
     * @param int $courseid
     * @param int $userid
     * @return array|null
     */
    private function export(int $courseid, int $userid): ?array {
        global $PAGE;
        $rank = levels_hud_rank::for_course($courseid, $userid);
        return $rank ? $rank->export_for_template($PAGE->get_renderer('core')) : null;
    }

    /**
     * The rank is the level reached, with the way to the next level and the points from this course.
     */
    public function test_rank(): void {
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $course = $gen->create_course();
        $other = $gen->create_course();
        $student = $gen->create_and_enrol($course, 'student');
        $this->setUser($student);

        $this->assertNull($this->export($course->id, $student->id));

        $skillid = $this->create_skill('Navigation');
        $this->enable_skill($course->id, $skillid, 40);
        $data = $this->export($course->id, $student->id);
        $this->assertSame(get_string('levelshudnorank', 'tool_skills'), $data['rank']);
        $this->assertSame(0, $data['percent']);
        $this->assertFalse($data['hashere']);

        $skill = skills::get($skillid);
        $skill->set_userskill_points($student->id, 20, new points_change(points_history::REASON_AWARD, 'course', 1, $other->id));
        $skill->set_userskill_points($student->id, 55, new points_change(points_history::REASON_AWARD, 'course', 2, $course->id));
        $data = $this->export($course->id, $student->id);
        $this->assertSame('Cadet', $data['rank']);
        $this->assertSame(55, $data['points']);
        // From 30 (Cadet) to 80 (Pilot): 25 of 50 points.
        $this->assertSame(50, $data['percent']);
        $this->assertSame(35, $data['here']);
        $this->assertSame('+35 here', $data['herelabel']);
        $this->assertStringContainsString('25 points to Pilot', $data['label']);

        $skill->set_userskill_points($student->id, 90, new points_change(points_history::REASON_AWARD, 'course', 3, $course->id));
        $data = $this->export($course->id, $student->id);
        $this->assertSame('Pilot', $data['rank']);
        $this->assertSame(100, $data['percent']);
    }

    /**
     * With several skills, the HUD shows the one with the most points from this course, then the most points to earn.
     */
    public function test_several_skills(): void {
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $course = $gen->create_course();
        $student = $gen->create_and_enrol($course, 'student');
        $this->setUser($student);
        $first = $this->create_skill('Astronomy');
        $second = $this->create_skill('Navigation');
        $this->enable_skill($course->id, $first, 10);
        $this->enable_skill($course->id, $second, 50);

        $this->assertSame($second, $this->export($course->id, $student->id)['skillid']);

        $change = new points_change(points_history::REASON_AWARD, 'activity', 1, $course->id);
        skills::get($first)->set_userskill_points($student->id, 5, $change);
        $this->assertSame($first, $this->export($course->id, $student->id)['skillid']);
    }

    /**
     * Without access to the skills of the course, as when the profile Skills section is disabled, the HUD shows nothing.
     */
    public function test_disabled(): void {
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $course = $gen->create_course();
        $student = $gen->create_and_enrol($course, 'student');
        $this->setUser($student);
        $this->enable_skill($course->id, $this->create_skill('Navigation'), 40);
        $this->assertNotNull($this->export($course->id, $student->id));

        set_config('profiledisplay', helper::PROFILEDISPLAY_DISABLED, 'tool_skills');
        $this->assertNull($this->export($course->id, $student->id));
    }

    /**
     * The hook callback adds the rank below the pilot of the HUD, when format_levels is installed.
     */
    public function test_hook_callback(): void {
        if (!class_exists(\format_levels\hook\hud_widgets::class)) {
            $this->markTestSkipped('format_levels with the HUD is not installed.');
        }
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $course = $gen->create_course(['format' => 'levels', 'numsections' => 1]);
        $student = $gen->create_and_enrol($course, 'student');
        $this->setUser($student);
        $this->enable_skill($course->id, $this->create_skill('Navigation'), 40);

        $section = get_fast_modinfo($course)->get_section_info(1);
        $hook = new \format_levels\hook\hud_widgets($course, $section, $student);
        hook_callbacks::levels_hud($hook);
        $widgets = $hook->get_widgets($hook::SLOT_PILOT);
        $this->assertSame(['tool_skills_rank'], array_column($widgets, 'name'));
        $this->assertInstanceOf(levels_hud_rank::class, $widgets[0]['widget']);

        // Where the format draws a ring around the pilot, the progress fills it and the widget has no bar of its own.
        if (method_exists($hook, 'get_pilot_progress')) {
            global $PAGE;
            $progress = $hook->get_pilot_progress();
            $this->assertSame('tool_skills_rank', $progress['name']);
            $this->assertIsInt($progress['percent']);
            $this->assertStringContainsString('Navigation', $progress['label']);
            $data = $widgets[0]['widget']->export_for_template($PAGE->get_renderer('core'));
            $this->assertTrue($data['ring']);
            $html = $PAGE->get_renderer('core')->render_from_template('tool_skills/levels_hud_rank', $data);
            $this->assertStringNotContainsString('progressbar', $html);
        }
    }
}
