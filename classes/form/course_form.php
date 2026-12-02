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
 * Tool skills - Course form.
 *
 * @package   tool_skills
 * @copyright 2023, bdecent gmbh bdecent.de
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_skills\form;

defined('MOODLE_INTERNAL') || die();

use tool_skills\skills;
use tool_skills\courseskills;
use moodle_url;
use stdClass;

require_once($CFG->libdir . '/formslib.php');

/**
 * Form to assign the skills to the courses.
 */
class course_form extends \core_form\dynamic_form {
    /**
     * Defined the fields for the skill.
     *
     * @return void
     */
    public function definition() {
        global $DB;

        $mform = $this->_form;

        $skill = $this->optional_param('skill', 0, PARAM_INT);
        $courseid = $this->optional_param('courseid', 0, PARAM_INT);

        // Skill id.
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        // Skill id.
        $mform->addElement('hidden', 'skill', $skill);
        $mform->setType('skill', PARAM_INT);

        // Courseid hidden field.
        $mform->addElement('hidden', 'courseid', $courseid);
        $mform->setType('courseid', PARAM_INT);

        // Add the status element.
        $statusoptions = [
            skills::STATUS_DISABLE => get_string('disabled', 'tool_skills'),
            skills::STATUS_ENABLE => get_string('enabled', 'tool_skills'),
        ];
        $mform->addElement('select', 'status', get_string('status', 'tool_skills'), $statusoptions);
        $mform->addHelpButton('status', 'status', 'tool_skills');

        // Completion level — fetch first so we can conditionally show level-based options.
        $skill = $this->optional_param('skill', 0, PARAM_INT);
        $levels = $DB->get_records_menu('tool_skills_levels', ['skill' => $skill], 'points ASC, id ASC', 'id, name');

        // Upon completion.
        $options = [
            skills::COMPLETIONNOTHING => get_string('completionnothing', 'tool_skills'),
            skills::COMPLETIONPOINTS => get_string('completionpoints', 'tool_skills'),
        ];
        if (!empty($levels)) {
            $options[skills::COMPLETIONSETLEVEL] = get_string('completionsetlevel', 'tool_skills');
            $options[skills::COMPLETIONFORCELEVEL] = get_string('completionforcelevel', 'tool_skills');
        }
        $mform->addElement('select', 'uponcompletion', get_string('uponcompletion', 'tool_skills'), $options);
        $mform->addHelpButton('uponcompletion', 'uponcompletion', 'tool_skills');

        // Completion points element.
        $mform->addElement('text', 'points', get_string('completionpoints', 'tool_skills'));
        // Raw text, so that validation() sees what was entered (PARAM_INT turns "abc" into 0); saved as an integer.
        $mform->setType('points', PARAM_RAW_TRIMMED);
        $mform->hideIf('points', 'uponcompletion', 'neq', skills::COMPLETIONPOINTS);
        $mform->addHelpButton('points', 'completionpoints', 'tool_skills');

        // List of levels to complete.
        $mform->addElement('select', 'level', get_string('completionlevel', 'tool_skills'), $levels);
        $mform->hideIf('level', 'uponcompletion', 'in', [skills::COMPLETIONNOTHING, skills::COMPLETIONPOINTS]);
        $mform->addHelpButton('level', 'completionlevel', 'tool_skills');
    }

    /**
     * Check the access for the submit data to this form.
     *
     * @return void
     */
    protected function check_access_for_dynamic_submission(): void {
        $courseid = $this->optional_param('courseid', 0, PARAM_INT);
        require_capability('tool/skills:managecourseskillslist', \context_course::instance($courseid));
    }

    /**
     * Get the context of this form used.
     *
     * @return \context
     */
    protected function get_context_for_dynamic_submission(): \context {
        // Course record id.
        $courseid = $this->optional_param('courseid', 0, PARAM_INT);

        return $courseid ? \context_course::instance($courseid) : \context_system::instance();
    }

    /**
     * Process the submission from AJAX.
     *
     * @return bool
     */
    public function process_dynamic_submission() {
        global $DB;

        // Get the submitted content data.
        $record = (object) $this->get_data();

        // Never trust the submitted primary key or courseid for the write target. The caller was only
        // authorised (see check_access_for_dynamic_submission) against the courseid request parameter,
        // so resolve the row from that course and the skill, mirroring update_status(). This prevents a
        // teacher in one course from targeting another course's tool_skills_courses row via a crafted id.
        $courseid = $this->optional_param('courseid', 0, PARAM_INT);
        $record->courseid = $courseid;
        // The points field is raw text for its validation (SKI-245); it is stored as an integer.
        $record->points = (int) ($record->points ?? 0);

        // Reject a skill that is not available to this course, and a level that does not belong to it.
        if (!courseskills::is_skill_available_for_course((int) $record->skill, $courseid)) {
            throw new \moodle_exception('skillnotavailableincourse', 'tool_skills');
        }
        if (
            in_array((int) $record->uponcompletion, [skills::COMPLETIONSETLEVEL, skills::COMPLETIONFORCELEVEL], true)
                && !empty($record->level)
                && !courseskills::level_belongs_to_skill((int) $record->level, (int) $record->skill)
        ) {
            throw new \moodle_exception('invalidlevelforskill', 'tool_skills');
        }

        $existing = $DB->get_record('tool_skills_courses', ['skill' => $record->skill, 'courseid' => $courseid]);
        if ($existing) {
            // Update the existing course skill record for this course.
            $record->id = $existing->id;
            $record->timemodified = time();
            $DB->update_record('tool_skills_courses', $record);
        } else {
            // New record add the created time.
            unset($record->id);
            $record->timecreated = time();
            // Insert the record of the new skill.
            $DB->insert_record('tool_skills_courses', $record);
        }
        // Increase or decrease the course points based on the updated course skill data.
        courseskills::get($record->courseid)->manage_users_completion($record->skill, $record->status);

        return true;
    }

    /**
     * Set the data to form. Need to call this method on direct data setup.
     *
     * @return void
     */
    public function set_data_for_dynamic_submission(): void {
        global $DB;

        $courseid = $this->optional_param('courseid', 0, PARAM_INT);
        $skillid = $this->optional_param('skill', 0, PARAM_INT);

        $defaults = [
            'courseid' => $courseid,
            'skill' => $skillid,
        ];

        if ($skillid && $courseid) {
            $record = (array) $DB->get_record('tool_skills_courses', ['skill' => $skillid, 'courseid' => $courseid]);
            $defaults += $record;
        }

        // Setup the block config data to form.
        $this->set_data($defaults);
    }

    /**
     * Returns the URL fo the page to submit the data.
     *
     * @return moodle_url
     */
    protected function get_page_url_for_dynamic_submission(): moodle_url {
        return new moodle_url(
            '/admin/tool/skills/manage/courselist.php',
            ['courseid' => $this->optional_param('courseid', 0, PARAM_INT)]
        );
    }

    /**
     * Validate form submission.
     *
     * The points to award must be a whole number other than 0, as on the activity form; a negative number deducts
     * points (see the help of the field). PARAM_INT turned text such as "abc" into 0 without an error (SKI-245).
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);

        if ((int) ($data['uponcompletion'] ?? 0) === skills::COMPLETIONPOINTS) {
            $raw = trim((string) ($data['points'] ?? ''));
            if (!preg_match('/^-?\d+$/', $raw) || (int) $raw === 0) {
                $errors['points'] = get_string('error:numeric', 'tool_skills');
            }
        }

        return $errors;
    }

    /**
     * Update the status of the skill in course.
     *
     * @param int $skillid
     * @param int $courseid
     * @param bool $status
     * @return void
     */
    public static function update_status(int $skillid, int $courseid, bool $status): void {
        global $DB;

        $record = new stdClass();
        $record->skill = $skillid;
        $record->courseid = $courseid;

        if ($result = $DB->get_record('tool_skills_courses', (array) $record)) {
            $result->status = $status;
            $DB->update_record('tool_skills_courses', $result);
        } else {
            $record->status = $status;
            $DB->insert_record('tool_skills_courses', $record);
        }

        // Manage the users completion data.
        courseskills::get($record->courseid)->manage_users_completion($record->skill, $status);
    }
}
