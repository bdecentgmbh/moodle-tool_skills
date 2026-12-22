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
 * Tool skills - Skills list table currently in use.
 *
 * @package    tool_skills
 * @copyright  2023 bdecent GmbH <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_skills\table;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/lib/tablelib.php');

use stdClass;
use moodle_url;
use core_course_category;
use core\output\notification;
use core_table\dynamic;
use html_writer;
use tool_skills\courseskills;
use tool_skills\skills;

/**
 * Skills list table.
 */
class course_skills_table extends \table_sql {
    /**
     * ID of the course to fetch skills.
     *
     * @var int
     */
    protected $courseid;

    /**
     * Table contructor to define columns and headers.
     *
     * @param int $courseid Unique ID
     */
    public function __construct($courseid) {

        $this->courseid = $courseid;

        // Call parent constructor.
        parent::__construct($courseid);

        // Define table headers and columns.
        $columns = ['identitykey', 'name', 'description', 'uponcompletion', 'actions'];
        $headers = [
            get_string('key', 'tool_skills'),
            get_string('name', 'core'),
            get_string('description', 'core'),
            get_string('uponcompletion', 'tool_skills'),
            get_string('actions'),
        ];

        $this->define_columns($columns);
        $this->define_headers($headers);

        // Remove sorting for some fields.
        $this->sortable(false);

        // Do not make the table collapsible.
        $this->collapsible(false);

        $this->set_attribute('id', 'tool_skills_list');
    }

    /**
     * Skills are listed in creation order; the table is not sortable and without this the row order
     * would depend on the database.
     *
     * @return string
     */
    public function get_sql_sort() {
        return 's.id ASC';
    }

    /**
     * Get the skills list.
     *
     * @param int $pagesize
     * @param bool $useinitialsbar
     * @throws \dml_exception
     */
    public function query_db($pagesize, $useinitialsbar = true) {

        // Set the query values to fetch skills.
        $select = 's.*,
            sc.status as coursestatus, sc.uponcompletion, sc.courseid, sc.id as skillcourseid, sc.points, sc.level';

        $from = '{tool_skills} s
        LEFT JOIN {tool_skills_courses} sc ON sc.skill = s.id AND sc.courseid = :courseid';

        $this->set_sql($select, $from, 's.archived != 1 AND s.status <> 0', ['courseid' => $this->courseid]);

        parent::query_db($pagesize, $useinitialsbar);

        $categoryid = get_course($this->courseid)->category;

        $this->rawdata = array_filter($this->rawdata, function ($row) use ($categoryid) {
            $json = $row->categories ? json_decode($row->categories) : [];
            // Categories in the skill should be empty or its must contain the currrent course categoryid.
            return empty($json) || in_array($categoryid, $json);
        });
    }

    /**
     * Name of the skill column. Format the string to support multilingual.
     *
     * @param stdClass $row
     * @return string
     */
    public function col_name(stdClass $row): string {
        return format_string($row->name);
    }

    /**
     * Description of the skill.
     *
     * @param stdClass $row
     * @return string
     */
    public function col_description(stdClass $row): string {
        return format_text($row->description, FORMAT_HTML, ['overflowdiv' => false]);
    }

    /**
     * Categories list where this skill is available.
     *
     * @param stdClass $row
     * @return string
     */
    public function col_uponcompletion(stdClass $row): string {

        $completion = $row->uponcompletion ?? 0;

        switch ($completion) {
            case skills::COMPLETIONFORCELEVEL:
                return get_string('completionforcelevel', 'tool_skills') . ' - ' . \tool_skills\level::get($row->level)->get_name();

            case skills::COMPLETIONPOINTS:
                return get_string('completionpoints', 'tool_skills') . ' - ' . $row->points;

            case skills::COMPLETIONSETLEVEL:
                return get_string('completionsetlevel', 'tool_skills') . ' - ' . \tool_skills\level::get($row->level)->get_name();

            case skills::COMPLETIONNOTHING:
            default:
                return get_string('completionnothing', 'tool_skills');
        }
    }

    /**
     * Actions to manage the skill row. Like edit, change status, archive and delete.
     *
     * @param stdClass $row
     * @return string
     */
    public function col_actions(stdClass $row): string {
        global $OUTPUT, $CFG;

        // Base url to edit the skills. Editing normally happens in the JS modal (see data-target below);
        // this is the no-JS fallback, pointed at an existing page so it degrades to the list instead of a 404.
        $baseurl = new \moodle_url('/admin/tool/skills/manage/courselist.php', [
            'skill' => $row->id,
            'courseid' => $row->courseid ?: $this->courseid,
            'sesskey' => \sesskey(),
        ]);

        // Skills List URL.
        $listurl = new \moodle_url('/admin/tool/skills/manage/courselist.php', [
            'courseid' => $row->courseid ?: $this->courseid,
            'sesskey' => \sesskey(),
        ]);

        $actions = [];

        // Edit.
        $actions[] = [
            'url' => $baseurl,
            'icon' => new \pix_icon('t/edit', \get_string('edit')),
            'attributes' => ['class' => 'action-edit', 'data-target' => "toolskill-edit", "data-skillid" => $row->id],
        ];

        // Show/Hide.
        $inputclass = $CFG->branch >= 500 ? 'form-check-input' : 'custom-control-input';
        $labelclass = $CFG->branch >= 500 ? 'form-check-label' : 'custom-control-label';
        $switchclass = $CFG->branch >= 500 ? 'form-check form-switch' : 'custom-control custom-switch';
        $checked = ($row->coursestatus) ? ['checked' => 'checked'] : [];
        $checkbox = html_writer::div(
            html_writer::empty_tag(
                'input',
                // The link around the switch is the control: the checkbox only shows the state (SKI-246).
                ['type' => 'checkbox', 'class' => $inputclass, 'tabindex' => -1, 'aria-hidden' => 'true'] + $checked
            ) . html_writer::tag('span', '', ['class' => $labelclass, 'aria-hidden' => 'true']),
            $switchclass
        );

        // Skills status switch.
        $statusurl = new \moodle_url($listurl, ['t' => 'archive', 'skill' => $row->id,
            'action' => ($row->coursestatus) ? 'disable' : 'enable',
        ]);
        $statusclass = ' toolskills-status-switch ';
        $statusclass .= $row->coursestatus ? 'action-hide' : 'action-show';
        $actions[] = html_writer::link($statusurl->out(false), $checkbox, [
            'class' => $statusclass,
            'role' => 'switch',
            'aria-checked' => $row->coursestatus ? 'true' : 'false',
            'aria-label' => get_string('skillstatusswitch', 'tool_skills', format_string($row->name)),
        ]);

        $actionshtml = [];
        foreach ($actions as $action) {
            if (!is_array($action)) {
                $actionshtml[] = $action;
                continue;
            }
            $action['attributes']['role'] = 'button';
            $actionshtml[] = $OUTPUT->action_icon(
                $action['url'],
                $action['icon'],
                ($action['action'] ?? null),
                $action['attributes'],
            );
        }
        return html_writer::div(join('', $actionshtml), 'skill-course-actions skill-actions');
    }

    /**
     * Override the default "Nothing to display" message when no skills are available.
     *
     * @return void
     */
    public function print_nothing_to_display() {
        global $OUTPUT;

        // Show notification as html element.
        $notification = new notification(get_string('skillsnothingtodisplay', 'tool_skills'), notification::NOTIFY_INFO);
        $notification->set_show_closebutton(false); // No close button for this notification.

        echo $OUTPUT->render($notification); // Print the notification on page.
    }
}
