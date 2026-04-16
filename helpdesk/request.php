<?php
require('../../config.php');

require_login();

$systemcontext = context_system::instance();
require_capability('local/helpdesk:requesthelp', $systemcontext);

$courseid = optional_param('courseid', 0, PARAM_INT);
$course = $courseid ? get_course($courseid) : null;

$PAGE->set_url('/local/helpdesk/request.php', ['courseid' => $courseid]);
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('requesthelp', 'local_helpdesk'));
$PAGE->set_heading(get_string('requesthelp', 'local_helpdesk'));

$form = new \local_helpdesk\form\request_form();

if ($form->is_cancelled()) {
    redirect(new moodle_url('/'));
}

if ($data = $form->get_data()) {
    global $USER;

    $webhook = get_config('local_helpdesk', 'webhookurl');
    $token = get_config('local_helpdesk', 'webhooktoken');

    if (empty($webhook)) {
        throw new moodle_exception('Webhook-URL ist nicht konfiguriert.');
    }

    $timestamp = gmdate('Y-m-d\TH:i:s.000\Z');

    // Mapping für das alte Feld "type".
    $typemap = [
        'aufgabe' => 'task_help',
        'thema' => 'topic_help',
        'technik' => 'technical_help',
        'sonstiges' => 'general_help',
    ];

    $legacytype = $typemap[$data->category] ?? 'help_request';

    $payload = [
        // Altes Format.
        'title' => 'Helpdesk: ' . $data->topic . ' - ' . fullname($USER),
        'type' => $legacytype,
        'batch' => $course ? (string)$course->id : '',
        'topic' => $data->topic,
        'comment' => $data->message,
        'date' => $timestamp,
        'assignedTo' => null,
        'assignedBy' => null,

        // Neues Format.
        'event' => 'help_request',
        'source' => 'moodle',
        'user' => [
            'id' => $USER->id,
            'email' => $USER->email,
            'name' => fullname($USER),
        ],
        'course' => $course ? [
            'id' => $course->id,
            'fullname' => $course->fullname,
            'shortname' => $course->shortname,
        ] : null,
        'category' => $data->category,
        'message' => $data->message,
        'timestamp' => $timestamp
    ];

    $headers = [
        'Content-Type: application/json'
    ];

    if (!empty($token)) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    $curl = new curl();
    $response = $curl->post(
        $webhook,
        json_encode($payload),
        [
            'CURLOPT_HTTPHEADER' => $headers,
            'CURLOPT_TIMEOUT' => 20,
        ]
    );

    redirect(new moodle_url('/'), get_string('success_help', 'local_helpdesk'));
}

echo $OUTPUT->header();
$form->display();
echo $OUTPUT->footer();