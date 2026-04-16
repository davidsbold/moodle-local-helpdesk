<?php
namespace local_helpdesk\form;
defined('MOODLE_INTERNAL') || die();
require_once($GLOBALS['CFG']->libdir . '/formslib.php');

class request_form extends \moodleform {
    public function definition() {
        $mform = $this->_form;

        // Visuelle Anleitung für maximale Intuition
        $mform->addElement('static', 'help_header', '', '
            <div style="background: #e7f3ff; border-radius: 8px; padding: 20px; border-left: 6px solid #007bff; margin-bottom: 25px;">
                <h3 style="margin-top:0; color: #0056b3;">Brauchst du Hilfe? So geht’s:</h3>
                <p style="font-size: 1.1em; margin-bottom: 10px;">Beschreibe uns kurz dein Anliegen. Wir schauen uns das an und melden uns bei dir!</p>
                <div style="display: flex; gap: 15px; align-items: flex-start; background: white; padding: 10px; border-radius: 5px; border: 1px solid #d1e7ff;">
                    <span style="font-size: 1.5em;">📸</span>
                    <span><b>Tipp:</b> Wenn du eine Fehlermeldung siehst, lade einen Screenshot bei OneDrive hoch und füge den Link unten ein. Dann wissen wir sofort, was los ist.</span>
                </div>
            </div>');

        $mform->addElement('select', 'category', 'Wobei brauchst du Unterstützung?', [
            'aufgabe' => 'Ich habe eine Frage zu einer Aufgabe',
            'inhalt' => 'Ich verstehe einen Kurs-Inhalt nicht',
            'technik' => 'Ich habe ein technisches Problem (z.B. Login, Video)',
            'sonstiges' => 'Ich habe ein anderes Anliegen'
        ]);

        $mform->addElement('textarea', 'message', 'Deine Nachricht an uns', [
            'rows' => 6, 
            'cols' => 50, 
            'placeholder' => 'Beschreibe hier kurz dein Problem oder deine Frage...'
        ]);
        $mform->addRule('message', 'Bitte schreibe uns kurz, worum es geht.', 'required', null, 'client');
        $mform->setType('message', PARAM_TEXT);

        $mform->addElement('text', 'onedrivelink', 'Link zum Screenshot oder Video (Optional)', [
            'size' => 50,
            'placeholder' => 'https://1drv.ms/u/s!...'
        ]);
        $mform->addHelpButton('onedrivelink', 'onedrivelink', 'local_helpdesk');
        $mform->setType('onedrivelink', PARAM_URL);

        $this->add_action_buttons(true, 'Anfrage jetzt absenden');
    }
}