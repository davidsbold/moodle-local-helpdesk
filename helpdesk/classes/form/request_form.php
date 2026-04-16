<?php
namespace local_helpdesk\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

class request_form extends \moodleform {
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('select', 'category', get_string('category', 'local_helpdesk'), [
            'aufgabe' => 'Frage zu einer Aufgabe',
            'thema' => 'Frage zu einem Thema',
            'technik' => 'Technisches Problem',
            'sonstiges' => 'Etwas anderes'
        ]);
        $mform->setType('category', PARAM_TEXT);

        $mform->addElement('textarea', 'message', get_string('message', 'local_helpdesk'));
        $mform->setType('message', PARAM_TEXT);
        $mform->addRule('message', null, 'required', null, 'client');

        $this->add_action_buttons(true, get_string('submitrequest', 'local_helpdesk'));
    }
}