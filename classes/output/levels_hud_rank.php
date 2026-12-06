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

namespace tool_skills\output;

use core\output\named_templatable;
use renderable;
use renderer_base;
use tool_skills\helper;
use tool_skills\points_history;
use tool_skills\skills;

/**
 * The rank of a learner in the skill of a course, for the HUD of the level maps of format_levels.
 *
 * The rank is the level the learner has reached in the skill, site-wide. The bar shows the way to the next level, and
 * the points the learner earned in this course are shown as "+N here".
 *
 * @package    tool_skills
 * @copyright  2026 bdecent gmbh <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class levels_hud_rank implements named_templatable, renderable {
    /** @var bool Whether the HUD shows the progress as a ring around the pilot. */
    protected $ring = false;

    /**
     * Constructor.
     *
     * @param skills $skill The skill.
     * @param int $userid The learner.
     * @param int $courseid The course of the level map.
     */
    public function __construct(
        /** @var skills The skill. */
        protected skills $skill,
        /** @var int The learner. */
        protected int $userid,
        /** @var int The course of the level map. */
        protected int $courseid
    ) {
    }

    /**
     * Get the rank of a learner in the skill of a course.
     *
     * With several skills in the course, the one in which the learner earned the most points in this course, then the
     * one for which the course awards the most points, then by name.
     *
     * @param int $courseid The course.
     * @param int $userid The learner.
     * @return self|null Null when the course awards no skill, or the learner may not see the skills of the course.
     */
    public static function for_course(int $courseid, int $userid): ?self {
        global $DB;

        if (!helper::can_open_course_page(\context_course::instance($courseid))) {
            return null;
        }
        $skillids = array_keys(helper::get_course_skills($courseid));
        if (!$skillids) {
            return null;
        }
        $awarded = $DB->get_records_menu('tool_skills_courses', ['courseid' => $courseid, 'status' => 1], '', 'skill, points');
        $order = [];
        foreach ($skillids as $position => $skillid) {
            $order[$skillid] = [-points_history::get_course_points($userid, $skillid, $courseid),
                -(int) ($awarded[$skillid] ?? 0), $position];
        }
        asort($order);
        return new self(skills::get((int) array_key_first($order)), $userid, $courseid);
    }

    /**
     * Get the name of the template.
     *
     * @param renderer_base $renderer
     * @return string
     */
    public function get_template_name(renderer_base $renderer): string {
        return 'tool_skills/levels_hud_rank';
    }

    /**
     * Whether the HUD shows the progress to the next rank as a ring around the pilot, so the widget has no bar.
     *
     * @param bool $ring
     * @return void
     */
    public function set_ring(bool $ring): void {
        $this->ring = $ring;
    }

    /**
     * Get the progress of the learner to the next rank of the skill.
     *
     * @return array percent (100 at the highest rank), label, the current rank and the next one (null at the top), and
     *     the points of the learner.
     */
    public function get_progress(): array {
        $userskill = $this->skill->get_user_skill($this->userid, false);
        $points = $userskill ? (int) $userskill->points : 0;
        $current = null;
        $next = null;
        foreach ($this->skill->get_levels() as $level) {
            if ($points >= (int) $level->points) {
                $current = $level;
            } else if (!$next) {
                $next = $level;
            }
        }
        $from = $current ? (int) $current->points : 0;
        $percent = $next ? (int) floor(($points - $from) / max(1, (int) $next->points - $from) * 100) : 100;
        $skillname = format_string($this->skill->get_name());
        $rank = $current ? format_string($current->name) : get_string('levelshudnorank', 'tool_skills');
        return [
            'percent' => $percent,
            'points' => $points,
            'rank' => $rank,
            'next' => $next,
            'label' => $next
                ? get_string('levelshudrank', 'tool_skills', ['skill' => $skillname, 'rank' => $rank,
                    'next' => format_string($next->name), 'points' => (int) $next->points - $points])
                : get_string('levelshudrankmax', 'tool_skills', ['skill' => $skillname, 'rank' => $rank]),
        ];
    }

    /**
     * Export the rank for the template.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        $progress = $this->get_progress();
        $here = points_history::get_course_points($this->userid, $this->skill->get_id(), $this->courseid);
        return [
            'skillid' => $this->skill->get_id(),
            'skill' => format_string($this->skill->get_name()),
            'rank' => $progress['rank'],
            'points' => $progress['points'],
            'percent' => $progress['percent'],
            'here' => $here,
            'hashere' => $here > 0,
            'herelabel' => get_string('levelshudhere', 'tool_skills', $here),
            'label' => $progress['label'],
            'ring' => $this->ring,
            'tonext' => $progress['next'] ? get_string('levelshudtonext', 'tool_skills', $progress['percent']) : '',
        ];
    }
}
