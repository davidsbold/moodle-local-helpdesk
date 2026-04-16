<?php
require('../../config.php');
require_login();

// 1. Kurs-Kontext sicherstellen
$courseid = optional_param('courseid', SITEID, PARAM_INT);
$course = get_course($courseid);
$context = ($courseid == SITEID) ? context_system::instance() : context_course::instance($courseid);

// 2. Berechtigung prüfen
require_capability('local/helpdesk:requesthelp', context_system::instance());

$PAGE->set_url('/local/helpdesk/request.php', ['courseid' => $courseid]);
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Support anfordern');
$PAGE->set_heading('Hilfe für: ' . format_string($course->fullname));

$form = new \local_helpdesk\form\request_form();

if ($form->is_cancelled()) {
    redirect(new moodle_url('/course/view.php', ['id' => $courseid]));
}

if ($data = $form->get_data()) {
    global $USER;

    $webhook = get_config('local_helpdesk', 'webhookurl');
    $token = get_config('local_helpdesk', 'webhooktoken');

    // Rollen-Ermittlung für den Support
    $roles = get_user_roles($context, $USER->id);
    $rolenames = array_map(function($role) { return $role->shortname; }, $roles);
    $current_role = implode(', ', $rolenames) ?: 'Teilnehmer (Standard)';

    $payload = [
        'event' => 'help_request',
        'timestamp' => gmdate('Y-m-d\TH:i:s.000\Z'),
        'nutzer' => [
            'name' => fullname($USER),
            'email' => $USER->email,
            'rolle' => $current_role
        ],
        'kurs' => [
            'name' => $course->fullname,
            'id' => $course->id,
            'link' => (string)new moodle_url('/course/view.php', ['id' => $course->id])
        ],
        'anliegen' => [
            'kategorie' => $data->category,
            'nachricht' => $data->message,
            'screenshot_link' => $data->onedrivelink ?: 'Kein Link hinterlegt'
        ]
    ];

    $curl = new curl();
    $headers = ['Content-Type: application/json'];
    if (!empty($token)) { $headers[] = 'Authorization: Bearer ' . $token; }
    
    $curl->post($webhook, json_encode($payload), ['CURLOPT_HTTPHEADER' => $headers]);

    // Erfolgserlebnis für den Nutzer
    redirect(new moodle_url('/course/view.php', ['id' => $courseid]), 'Deine Nachricht wurde gesendet! Wir helfen dir so schnell wie möglich.');
}

echo $OUTPUT->header();
$form->display();
echo $OUTPUT->footer();