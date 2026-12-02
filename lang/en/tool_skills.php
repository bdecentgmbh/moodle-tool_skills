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
 * Tool Skills - Language strings.
 *
 * @package   tool_skills
 * @copyright 2023 bdecent GmbH <https://bdecent.de>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die('No direct access');

$string['active'] = 'Active';
$string['activeskills'] = 'Active skills';
$string['activeskillwarning'] = 'Are you sure! do you want to activate this skill and its levels';
$string['activitiesentity'] = 'Activities';
$string['activitiestatsentity'] = 'Activity completion';
$string['activityname'] = 'Activity name';
$string['allskills'] = 'All skills';
$string['archive'] = 'Archive';
$string['archiveskill'] = 'Are you sure! do you want to archive this skill and its levels';
$string['archiveskills'] = 'Archived skills';
$string['assignskills'] = 'Assign skills';
$string['assignskills_desc'] = 'Customize the skills associated with this course. Activate or deactivate specific skills to align with your teaching objectives. By default, all skills are disabled. Simply enable the ones that fit your course content and goals. ';
$string['availableincoursecategories'] = 'Available in course categories';
$string['availableincoursecategories_help'] = 'Select the categories to make this skill available to the courses in that category only. If no category is selected, the course will be available globally across all categories.';
$string['awards'] = 'Awards';
$string['baselevelheading'] = 'Base level info';
$string['baselevelname'] = 'Base level name';
$string['baselevelname_help'] = 'This is the name assigned to the base level of the skill. The base level represents the starting point for skill progression.';
$string['baselevelpoint'] = 'Base level point';
$string['baselevelpoint_help'] = 'The number of points required to achieve the base level of the skill. This indicates the minimum proficiency level for the skill.';
$string['catalog'] = 'Courses for skills';
$string['catalog_desc'] = 'The courses that award skills, and what you earn in each of them.';
$string['catalogforskill'] = 'Courses that award {$a}';
$string['categoryidnumber'] = 'Category idnumber';
$string['categoryname'] = 'Category name';
$string['categoryvisiblity'] = 'Category visibility';
$string['complete'] = 'Complete';
$string['complete_fail'] = 'Failed';
$string['complete_pass'] = 'Passed';
$string['completionforcelevel'] = 'Force level';
$string['completionforcelevelresult'] = 'Force to ';
$string['completionlevel'] = 'Level';
$string['completionlevel_help'] = 'Choose the desired skill level for this course. Upon completion, the student will receive the corresponding number of points required to achieve the selected level.';
$string['completionnothing'] = 'Nothing';
$string['completionnothingresult'] = 'Nothing';
$string['completionpoints'] = 'Points';
$string['completionpoints_help'] = 'Enter the number of skill points to be awarded or deducted. Use a positive number to add points and a negative number to deduct points.
<br>Example:
<li>Entering "50" will add 50 points.</li>
<li>Entering "-20" will deduct 20 points.</li>';
$string['completionpointsgrade'] = 'Points by grade';
$string['completionpointsresult'] = 'Points upto ';
$string['completionsetlevel'] = 'Set level';
$string['completionsetlevelresult'] = 'Set to ';
$string['conditionassignedusers'] = 'Relative role users';
$string['conditionusercohort'] = 'Users in same cohort';
$string['coursecount'] = 'Number of courses';
$string['coursenavigation'] = 'Course skills navigation';
$string['coursepoints'] = 'From this course';
$string['courseskills'] = 'Set course skills';
$string['coursestatus'] = 'Assign skill to course';
$string['coursestatus_help'] = 'Select enable to assign the skill to course, then user will receive the points/level for course completion';
$string['coursesused'] = 'Courses using the skill';
$string['create'] = 'Create';
$string['createskill'] = 'Create skill';
$string['deleteskill'] = 'Are you sure! do you want to delete this skill and its levels';
$string['depth'] = 'Depth';
$string['description'] = 'Description';
$string['description_help'] = 'Enter the description for admin purpose';
$string['disabled'] = 'Disabled';
$string['earned'] = 'Earned';
$string['earnedincourse'] = 'How it is earned in this course';
$string['earnincourse'] = 'Earn it in this course';
$string['edit'] = 'Edit';
$string['editskill'] = 'Edit skill';
$string['enabled'] = 'Enabled';
$string['enrolled'] = 'Enrolled';
$string['entitycategory'] = 'Category';
$string['error:identityexists'] = 'A skill with this key already exists. Please use a unique key.';
$string['error:invalidcolor'] = 'Enter a valid hex colour (for example #3b82f6) or leave the field empty';
$string['error:levelpoints'] = 'Each level needs more points than the level before it ({$a}).';
$string['error:numeric'] = 'Value should be in numbers';
$string['error:skillsnotfound'] = 'Skill record not found for the given id';
$string['eventskillarchived'] = 'Skill archived';
$string['eventskillcreated'] = 'Skill created';
$string['eventskilldeleted'] = 'Skill deleted';
$string['eventskilllevelreached'] = 'Skill level reached';
$string['eventskillpointschanged'] = 'Skill points changed';
$string['eventskillrestored'] = 'Skill restored from the archive';
$string['eventskillupdated'] = 'Skill updated';
$string['formtab'] = 'Skills';
$string['generalsettings'] = 'General settings';
$string['grade'] = 'Grade';
$string['identitykey'] = 'Key';
$string['identitykey_help'] = 'Key to identity the skill, this should be unique value';
$string['incomplete'] = 'In complete';
$string['invalidlevelforskill'] = 'The selected level does not belong to this skill';
$string['key'] = 'Key';
$string['learningtime'] = 'Learning time';
$string['learningtime_help'] = 'Time to spend in the course to complete this skill';
$string['learningtimepill'] = 'Learning time: about {$a} to complete this skill.';
$string['levelcount'] = '{$a->level}: {$a->count}';
$string['leveldefaultname'] = 'Level {$a}';
$string['levelnotfound'] = 'Level not found';
$string['levelscolor'] = 'Level #{$a} color';
$string['levelscolor_help'] = 'Select a color to represent Level. This will override the general skill color for visualization purposes.';
$string['levelscount'] = 'Number of levels';
$string['levelscount_help'] = 'Choose the total number of levels for this skill. Select "No levels" for a points-only skill with no level structure. Selecting 1 gives a single level. Each additional level requires more points to achieve.';
$string['levelsimage'] = 'Level #{$a} image';
$string['levelsimage_help'] = 'Upload an image that depicts Level of skill. This will be used for visualization.';
$string['levelsname'] = 'Level #{$a} name';
$string['levelsname_help'] = 'Enter the name for level';
$string['levelsnohead'] = 'Level #{$a} info';
$string['levelspoint'] = 'Level #{$a} point';
$string['levelspoint_help'] = 'Enter the number of points required to achieve Level. This field is required.';
$string['managecourseskills'] = 'Manage course skills';
$string['manageskills'] = 'Manage skills';
$string['maximum'] = 'Maximum';
$string['menufindcourses'] = 'Find courses';
$string['menuuserspoints'] = 'Users\' points';
$string['modcompletionstatus'] = 'Completion status';
$string['modname'] = 'Mod name';
$string['nolevel'] = 'No level';
$string['nolevels'] = 'No levels';
$string['noskillsincourse'] = 'This course awards no skills.';
$string['overview'] = 'Overview';
$string['participantslevels'] = 'Participants\' levels';
$string['participantsprogress'] = 'Participants\' progress';
$string['path'] = 'Category path';
$string['pluginname'] = 'Skills';
$string['pointscomplete'] = 'Points to complete this skill: {$a} ';
$string['pointsearned'] = 'Points earned';
$string['pointsforcompletion'] = 'Max points';
$string['pointsfromcourse'] = '{$a} points from this course';
$string['privacy:awardlogs'] = 'Points awarded';
$string['privacy:history'] = 'Points history';
$string['privacy:metadata:awardlogs'] = 'Metadata for logs recording user points awarded for each method';
$string['privacy:metadata:awardlogs:method'] = 'Method by which the user earned points (course or activity)';
$string['privacy:metadata:awardlogs:methodid'] = 'ID of the method record detailing how points were earned';
$string['privacy:metadata:awardlogs:points'] = 'Points awarded for the skill to the user';
$string['privacy:metadata:awardlogs:timecreated'] = 'Time when awards were logged';
$string['privacy:metadata:awardlogs:userid'] = 'User ID for points awarded';
$string['privacy:metadata:history'] = 'Every change of a user\'s skill points, with its time, reason and source';
$string['privacy:metadata:history:courseid'] = 'Course of the source of the change';
$string['privacy:metadata:history:method'] = 'Type of the source of the change (course, activity, decay)';
$string['privacy:metadata:history:newlevel'] = 'Level the user had reached after the change';
$string['privacy:metadata:history:newpoints'] = 'Points of the user after the change';
$string['privacy:metadata:history:oldlevel'] = 'Level the user had reached before the change';
$string['privacy:metadata:history:oldpoints'] = 'Points of the user before the change';
$string['privacy:metadata:history:points'] = 'Points added or removed by the change';
$string['privacy:metadata:history:reason'] = 'Reason of the change (award, revoke, decay, import or other)';
$string['privacy:metadata:history:skill'] = 'ID of the skill';
$string['privacy:metadata:history:sourcename'] = 'Name of the source of the change at the time';
$string['privacy:metadata:history:timecreated'] = 'Time of the change';
$string['privacy:metadata:history:userid'] = 'User whose points changed';
$string['privacy:metadata:history:usermodified'] = 'User who made a manual change, for example a manual decay';
$string['privacy:metadata:userpoints'] = 'Metadata for points earned by the user for skills';
$string['privacy:metadata:userpoints:points'] = 'Points earned by the user for the skill';
$string['privacy:metadata:userpoints:skill'] = 'ID of the skill associated with points';
$string['privacy:metadata:userpoints:timecreated'] = 'Time when points were initially earned';
$string['privacy:metadata:userpoints:timemodified'] = 'Time when points were modified';
$string['privacy:metadata:userpoints:userid'] = 'User ID associated with earned points';
$string['privacy:userpoint'] = 'User point';
$string['profiledisplay'] = 'Skills on the user profile';
$string['profiledisplay_desc'] = 'What learners see in the Skills section of their own profile. <em>Skills with courses and activities</em> shows each skill with its level and points and lists the courses (and, with the Activity skills addon, the activities) that award it. <em>Skill totals only</em> shows each skill with its level and points, without the course and activity rows. <em>Disabled</em> removes the Skills section from the profile, the Skills page of courses for learners, and the Courses for skills page. Users who manage skills, targets or skill decay then find these pages in the menu of the Skills page of the courses they teach, and in the Skills section of Site administration; learners can no longer choose optional targets (Skill targets addon), which they do in the Skills section of their profile.';
$string['profiledisplaydetailed'] = 'Skills with courses and activities';
$string['profiledisplaytotals'] = 'Skill totals only';
$string['profileintro'] = 'Your level and points in the skills your courses award.';
$string['profilenoskills'] = 'Your courses award no skills yet.';
$string['progressforskill'] = 'Participants\' progress in {$a}';
$string['restrictedbyskill'] = 'Access to {$a->items} is restricted by the skill <strong>{$a->skill}</strong>, which can\'t be earned in this course at the moment. Learners can\'t meet these restrictions until the skill is enabled again, in this course and in <em>Manage skills</em>.';
$string['restrictedbyskillsitewide'] = 'Access to {$a->count} activities or sections in {$a->courses} courses is restricted by this skill. Learners can\'t meet these restrictions while the skill is disabled or archived; each course\'s <em>Manage course skills</em> page lists them.';
$string['sitemanagement'] = 'Site-wide';
$string['skill'] = 'Skill';
$string['skillcolor'] = 'Skill color';
$string['skillcolor_help'] = 'Color of the skill';
$string['skillcoursenotset'] = 'Course skill instance is not set';
$string['skillnotavailableincourse'] = 'This skill is not available for this course';
$string['skillnotfound'] = 'Skill not found';
$string['skillpoints'] = '{$a} - users points';
$string['skillproficients'] = 'Users that are proficient in this skill';
$string['skillprofilecategory'] = 'Skills';
$string['skills'] = 'Skills';
$string['skills:browsecourses'] = 'Find the courses that award skills';
$string['skills:manage'] = 'Manage skills';
$string['skills:managecourseskillslist'] = 'Manage course skills';
$string['skills:viewcourseparticipants'] = 'View the skill levels and points of a course\'s participants';
$string['skills:viewcourseskills'] = 'View the skills of a course';
$string['skills:viewotherspoints'] = 'View others points';
$string['skillsactivated'] = 'Skill has been activated';
$string['skillsarchived'] = 'Skill has been archived';
$string['skillsdatasource'] = 'Skills';
$string['skillsdeleted'] = 'Skills deleted';
$string['skillsincourse'] = 'Skills in this course';
$string['skillsincourse_desc'] = 'What this course and its activities award for each skill.';
$string['skillsincourse_learner'] = 'Completing this course and its activities earns you points for these skills. Points you earned in other courses count too.';
$string['skillslevel'] = 'Level';
$string['skillslevels'] = 'Levels';
$string['skillslist'] = 'List of skills';
$string['skillslist_desc'] = 'Create a new skill and edit exsiting skills';
$string['skillslisthead'] = 'Manage skills';
$string['skillsnothingtodisplay'] = 'Skills are not created yet or not in use, Create a new skill using the create button';
$string['skillsotherspoint_desc'] = 'This table displays the points earned by other users in this skill. It provides an overview of the achievements and progress of peers within the same skill category';
$string['skillsrpeort'] = 'Skills';
$string['skillstats'] = 'Skill statistics';
$string['skilltitle'] = 'Skill name';
$string['skilltitle_help'] = 'Name of the skill';
$string['skillusers'] = 'Users that have any points for skill';
$string['status'] = 'Status';
$string['status_help'] = 'Choose the status for this skill:
    <br>
    <b> Enabled: </b> The skill will be added to all courses that match the course categories setting below and can be configured by teachers. <br />
    <b> Disabled: </b> The skill will not be added to any courses and cannot be used by teachers.';
$string['subplugintype_skilladdon'] = 'Skill addon';
$string['subplugintype_skilladdon_plural'] = 'Skill addons';
$string['timearchived'] = 'Archived time';
$string['timemodified'] = 'Time modified';
$string['updatelevelscount'] = 'Update levels count';
$string['uponcompletion'] = 'Upon course completion';
$string['uponcompletion_help'] = '<ul><li><b>Add Points:</b> Upon course completion, award the specified number of skill points. (Note: Entering negative numbers will result in a reduction of points.)</li>
<li><b>Set Level:</b> Upon course completion, grant the points needed to reach the specified level, unless the student already has more points.</li>
<li><b>Force Level:</b> Upon course completion, adjust the points to match the amount required for the chosen level, regardless of the student\'s prior level/points. This may lead to students having fewer points than before.</li></ul>';
$string['uponcompletionresult'] = 'Upon completion';
$string['uponmodcompletion'] = 'Upon activity completion';
$string['uponmodcompletion_help'] = '<ul><li><b>Add Points:</b> Upon course module completion, award the specified number of skill points. (Note: Entering negative numbers will result in a reduction of points.)</li><li><b>Add Points By Grade:</b> Upon course module completion,  adds as many points as the grade achieved in the activity.</li>
<li><b>Set Level:</b> Upon course module completion, grant the points needed to reach the specified level, unless the student already has more points.</li>
<li><b>Force Level:</b> Upon course module completion, adjust the points to match the amount required for the chosen level, regardless of the student\'s prior level/points. This may lead to students having fewer points than before.</li></ul>';
$string['userpercentage'] = 'Percentage';
$string['userpoints'] = 'User earned points';
$string['userproficiency'] = 'Proficiency';
$string['userskillentity'] = 'User skill';
