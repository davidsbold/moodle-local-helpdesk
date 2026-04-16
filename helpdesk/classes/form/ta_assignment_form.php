<?php
namespace local_helpdesk\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

class ta_assignment_form extends \moodleform {
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('select', 'assignmenttype', get_string('assignmenttype', 'local_helpdesk'), [
            'correction' => 'Aufgabenkontrolle / Korrektur',
            'tutoring' => 'Themenspezifische Nachhilfe',
            'deepdive' => 'Deep Dive',
            'substitution' => 'Kursvertretung'
        ]);
        $mform->setType('assignmenttype', PARAM_TEXT);

        $mform->addElement('text', 'topic', get_string('topic', 'local_helpdesk'));
        $mform->setType('topic', PARAM_TEXT);
        $mform->addRule('topic', null, 'required', null, 'client');

        $mform->addElement('date_selector', 'date', get_string('date', 'local_helpdesk'));

        $mform->addElement('text', 'timefrom', get_string('timefrom', 'local_helpdesk'));
        $mform->setType('timefrom', PARAM_TEXT);
        $mform->addRule('timefrom', null, 'required', null, 'client');

        $mform->addElement('text', 'timeto', get_string('timeto', 'local_helpdesk'));
        $mform->setType('timeto', PARAM_TEXT);
        $mform->addRule('timeto', null, 'required', null, 'client');

        $mform->addElement('text', 'neededtas', get_string('neededtas', 'local_helpdesk'));
        $mform->setType('neededtas', PARAM_INT);

        $mform->addElement('textarea', 'comment', get_string('comment', 'local_helpdesk'));
        $mform->setType('comment', PARAM_TEXT);

        $this->add_action_buttons(true, get_string('requestta', 'local_helpdesk'));
    }
}