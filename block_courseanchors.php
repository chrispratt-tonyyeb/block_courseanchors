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
 * Version info.
 *
 * @package   block_courseanchors
 * @copyright Chris Pratt <chris@wiredspace.co.uk> Wiredspace Ltd (UK) 2025
 * @author    Chris Pratt <chris@wiredspace.co.uk>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

class block_courseanchors extends block_base {
    public function init() {
        $this->title = get_string('pluginname', 'block_courseanchors');
    }

    public function applicable_formats() {
        return ['course-view' => true];
    }

    public function get_content() {
        global $COURSE, $OUTPUT, $USER;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';

        // Load modinfo for the current user so availability/uservisible flags are calculated.
        $modinfo = get_fast_modinfo($COURSE);

        $sections = $modinfo->get_section_info_all();
        $cms = $modinfo->get_cms();

        // Build an array grouped by section.
        $bysection = [];
       foreach ($cms as $cm) {
    
        if (!$cm->has_view()) {
            continue;
        }

        if (!property_exists($cm, 'uservisible')) {
            $cm->get_user_visible();
        }

        if (!$cm->uservisible) {
            continue;
        }

        $sectionnum = $cm->sectionnum;

        if (!isset($bysection[$sectionnum])) {
            $bysection[$sectionnum] = [];
        }
        $bysection[$sectionnum][] = $cm;
    }

        // Render output: list sections and modules with in-page anchors.
        $html = html_writer::start_tag('div', ['class' => 'block_courseanchors_list']);
        $html .= html_writer::start_tag('ul');

        foreach ($sections as $sectionnum => $sectioninfo) {
            // Skip empty sections if there are no visible modules (and section is hidden).
            if (empty($bysection[$sectionnum])) {
                continue;
            }

            // Section link uses #section-{number}
            $sectionname = format_string($sectioninfo->name ? $sectioninfo->name : get_string('sectionname', 'format_topics') . ' ' . $sectionnum);
            $html .= html_writer::start_tag('li', ['class' => 'courseanchors-section']);
            $html .= html_writer::link(new moodle_url('#section-' . $sectionnum), $sectionname, ['class' => 'courseanchors-sectionlink']);
            // Modules in section
            $html .= html_writer::start_tag('ul', ['class' => 'courseanchors-modules']);
            if (!empty($bysection[$sectionnum])) {
                foreach ($bysection[$sectionnum] as $cm) {
                    $modname = format_string($cm->get_name());
                    // If the module is not available but shown (greyed out), show a label.
                    $extra = '';
                    if (property_exists($cm, 'available') && !$cm->available) {
                        // showavailability: 1 means it should be shown greyed out; 0 means hide completely.
                        if (!empty($cm->showavailability)) {
                            $extra = ' <span class="dimmed_text">(' . get_string('unavailable', 'block_courseanchors') . ')</span>';
                        } else {
                            // not shown - should have been filtered by uservisible earlier
                        }
                    }
                    $anchor = '#module-' . $cm->id;
                    $html .= html_writer::start_tag('li', ['class' => 'courseanchors-module']);
                    $html .= html_writer::link(new moodle_url($anchor), $modname . $extra, ['class' => 'courseanchors-modlink', 'data-cmid' => $cm->id]);
                    $html .= html_writer::end_tag('li');
                }
            }
            $html .= html_writer::end_tag('ul');

            $html .= html_writer::end_tag('li');
        }

        $html .= html_writer::end_tag('ul');
        $html .= html_writer::end_tag('div');

        // Attach JS module for smooth scrolling.
        $this->content->text = $html;
        $this->content->footer = '';

        // require our AMD module (located in amd/src)
        global $PAGE;

        $PAGE->requires->js_call_amd('block_courseanchors/scroll', 'init');

        return $this->content;
    }
}
