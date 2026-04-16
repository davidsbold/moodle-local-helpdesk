<?php
namespace local_helpdesk\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir.'/formslib.php');

class request_form extends \moodleform {

    public function definition() {

        $mform = $this->_form;

        $mform->addElement('select','category','Kategorie',[
            'Inhalt'=>'Inhalt',
            'Technik'=>'Technik',
            'Aufgabe'=>'Aufgabe'
        ]);

        $mform->addElement('textarea','message','Nachricht');
        $mform->setType('message',PARAM_TEXT);

        $this->add_action_buttons(true,'Anfrage senden');
    }

}