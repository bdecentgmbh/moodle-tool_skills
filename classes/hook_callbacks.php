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

/**
 * Callbacks of hooks of other plugins.
 *
 * @package    tool_skills
 * @copyright  2026 bdecent gmbh <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Show the rank of the learner in the skill of the course on the HUD of the level maps of format_levels.
     *
     * Nothing is added when the course awards no skill, or the learner may not see the skills of the course. Where the
     * format draws a ring around the pilot, the progress to the next rank fills it, and the widget is the text of the
     * rank, without a bar of its own that would look like the bar of the level.
     *
     * @param \format_levels\hook\hud_widgets $hook
     * @return void
     */
    public static function levels_hud(\format_levels\hook\hud_widgets $hook): void {
        $rank = output\levels_hud_rank::for_course((int) $hook->course->id, (int) $hook->user->id);
        if (!$rank) {
            return;
        }
        if (method_exists($hook, 'set_pilot_progress')) {
            ['percent' => $percent, 'label' => $label] = $rank->get_progress();
            $hook->set_pilot_progress('tool_skills_rank', $percent, $label);
            $rank->set_ring(true);
        }
        $hook->add_widget('tool_skills_rank', $hook::SLOT_PILOT, 200, $rank);
    }
}
