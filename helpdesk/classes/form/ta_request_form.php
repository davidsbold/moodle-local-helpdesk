<?php
namespace local_helpdesk\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

class ta_request_form extends \moodleform {
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('select', 'tatype', get_string('tatype', 'local_helpdesk'), [
            'tutoring' => 'Nachhilfe / Lernunterstützung',
            'correction' => 'Aufgaben kontrollieren / korrigieren',
            'deepdive' => 'Vertiefung zu einem Thema',
            'substitution' => 'Vertretung im Kurs'
        ]);
        $mform->setType('tatype', PARAM_TEXT);

        $mform->addElement('text', 'topic', get_string('topic', 'local_helpdesk'));
        $mform->setType('topic', PARAM_TEXT);
        $mform->addRule('topic', null, 'required', null, 'client');

        $mform->addElement('textarea', 'comment', get_string('comment', 'local_helpdesk'));
        $mform->setType('comment', PARAM_TEXT);
        $mform->addRule('comment', null, 'required', null, 'client');

        $this->add_action_buttons(true, get_string('submittarequest', 'local_helpdesk'));
    }
}