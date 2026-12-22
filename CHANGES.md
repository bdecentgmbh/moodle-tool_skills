# Changes

## 1.3 R4 (2026101403)

- Taking back the points of a course (disabling the skill in the course, or changing what the course awards)
  no longer makes a user's points negative when a decay has removed some of them since: the points stop at
  0. Activity skills takes back activity points the same way. Developers: `skills::points_after_revoke()`
  (SKI-239).
- A skill that is disabled or archived in *Manage skills* no longer awards points on course completion in
  courses where it is still enabled; Activity skills no longer awards points for it either (SKI-240).
- Restrictions by skills: *Manage course skills* lists the activities and sections whose access is restricted
  by a skill that can't be earned in the course (disabled there, or disabled or archived in *Manage skills*),
  so they don't stay locked unnoticed; disabling or archiving a skill in *Manage skills* says how many it
  still restricts. With availability_skills 1.3 R2, the restriction tells learners that the skill can't be
  earned at the moment (SKI-241).
- Help of *Upon activity completion*: *Points by grade* awards the points as soon as the learner is graded,
  also for a failing grade; the help said "upon completion" (SKI-242).
- *Skills* report source: *Users that are proficient in this skill* counts no users for a skill without
  levels. It counted every user with a points record, also with 0 points (SKI-244).
- Course skill form: *Points* must be a whole number other than 0, as on the activity form; text such as
  "abc" was saved as 0 without an error. A negative number deducts points, as its help says (SKI-245).
- Accessibility: the enable switches of *Manage skills* and *Manage course skills* are named for screen
  readers ("Enable Safety", on or off); the checkbox inside them only shows the state (SKI-246).
- Help texts and strings: the *Status* of a skill in a course has its own help (it used the help of the
  skill's status, which said an enabled skill is added to all courses); the help of the skill's status and
  of *Available in course categories* say what they do; confirmations without "Are you sure!"; "colour";
  typos; unused strings removed (SKI-247).
- Help of the *Status* of a skill in a course: disabling the skill takes back the points for completing the
  course; points already earned from its activities are kept. The help said all points the course awarded
  are taken back (SKI-255).
- Help of *Points by grade*: says when the points follow a new grade (assignment graded again, another quiz
  attempt) and that grade changes in the gradebook and manual grading of quiz questions don't change them.
  The help said the points always change with the grade (SKI-256).
- Changing what a course awards after a decay keeps the decay: the difference between the old and the new
  points is applied in one step (stopping at 0), so lower points can no longer leave a user with more points
  than before. Activity skills applies changed points and grades the same way. Developers:
  `skills::points_after_change()`, `skills::change_points()` (SKI-257).

## 1.3 R3 (2026101402)

- Skill decay (Skills bundle): managers and other users who are not site administrators can open the
  decay pages their capabilities allow (*Manage skill decay rules*, *Skill decay queue*, *Manual skill
  decay*). They got an *Access denied* error, because the Skills section of Site administration is built
  for site administrators only. Skill decay 1.3 R2.
- Security (Activity skills): only users with `tool/skills:managecourseskillslist` in an activity can save
  its award rule; before, any logged-in user could award themselves points through the form's web service
  (SKI-233). Activity skills 1.3 R3.
- Privacy: the *Points awarded* export of a course lists the user's own course awards, each skill under
  its own subpath. It could show another learner's award under the user's name, leave out the user's
  own, and keep only one skill of a course that awards several (SKI-236).

## 1.3 R2 (2026101401)

- Moodle 4.5: the Skills section of the user profile looks as on Moodle 5.x again. It used Bootstrap 5
  classes (accordion, gap, font weight and size) that Moodle 4.5's Bootstrap 4 does not have, so the skill
  panels showed as plain grey buttons without borders, spacing or collapse arrow. It now uses its own
  styles. A level without a colour shows as a grey badge (it was invisible on Moodle 5.x).
- Themes: the skill panels no longer have the Bootstrap accordion classes. Custom CSS that targets
  `.accordion-button` or `.accordion-body` in the Skills section should use `.toolskill-toggle` and
  `.toolskill-body`.

## 1.3 (2026101400)

Includes the changes of 1.2 R3 and 1.2 R4, which were released for this plugin only and not in a
Skills bundle.

### Skills on the user profile

- The profile section *Skills earned* is now called **Skills** and was redesigned: each skill shows its
  current level with the level's colour and image, the points earned out of the total, and a
  per-course breakdown with points chips. Addons can contribute per-course content (activity
  breakdown).
- New setting *Skills on the user profile* (Site administration > Plugins > Admin tools > Skills >
  General settings): skills with courses and activities (the default), skill totals only (no course
  and activity rows), or disabled (no Skills section on the profile).
- New hook `\tool_skills\hook\extend_profile_skill`: plugins can add pills below a skill's points in
  the profile Skills section, for example the points removed by decay or a target. A pill's details open
  in a popover when it is tapped, clicked or activated with the keyboard, also on touch devices. See the
  developer guide.
- The skill accordion works on Moodle 4.5, and pills of a collapsed skill are not covered by the
  skill's header.

### Skills and levels

- Skills and levels can carry a colour and levels an image; a skill may have no levels at all (points
  only). The level count now means the total number of levels.
- The course and activity navigation entry is now called **Skills**.
- The course skills list is always sorted the same way.
- The users' points report no longer fails with a database error (a regression in 1.2 R3).

### Addons

- Skill addons are pulled in as git submodules of this repository, including the new Targets addon
  (`skilladdon_targets`); only the submodule commits are recorded here, never the addon code.
  Customers with addon access install the Skills bundle, which contains this plugin with the addons in
  place. The former separate "Pro" repository no longer holds addon code.
- The source zips of this repository (GitHub releases) contain no empty folders for the addon
  submodules, which Moodle would report as plugins with a missing `version.php`.

### Compatibility, security and quality

- Moodle 5.2 and 5.3 support; Moodle 4.5 remains the minimum.
- Security fixes: the course skill form resolves where it saves from the course and checks that the
  level belongs to the skill; the risk flags of the capabilities were reviewed (MDL Shield findings).
- Database indexes on the award log and level tables; the deprecated `db/subplugins.php` is removed.
- PHPUnit suite added and Behat suites updated, with the Behat step
  `the user "…" has "…" points for the skill "…"` for the addons' suites. CI runs on every push to
  main and on pull requests, one job per Moodle version from 4.5 to 5.3.
- Documentation per audience (administrator, manager, teacher and developer guides).

## 1.2 (2026032400)

- Moodle 4.5 is the minimum; Moodle 5.1 support.
- Improved form to create skills.
- 1.2 R2 (2026032401): PHPDoc fixes, missing language strings and file headers.

## 1.1

- Moodle 4.5 and 5.0 compatibility.
- Admin settings category for Skills.
- Dash widget support (moved to addons in 1.2).
