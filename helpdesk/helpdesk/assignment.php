<?php
require('../../config.php');

require_login();

$systemcontext = context_system::instance();
require_capability('local/helpdesk:requestta', $systemcontext);

$courseid = optional_param('courseid', 0, PARAM_INT);
$course = $courseid ? get_course($courseid) : null;

$PAGE->set_url('/local/helpdesk/assignment.php', ['courseid' => $courseid]);
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('requestta', 'local_helpdesk'));
$PAGE->set_heading(get_string('requestta', 'local_helpdesk'));

$form = new \local_helpdesk\form\ta_request_form();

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

    $payload = [
        // Altes Format.
        'title' => 'TA ' . $data->tatype . ' - ' . fullname($USER),
        'type' => $data->tatype,
        'batch' => $course ? (string)$course->id : '',
        'topic' => $data->topic,
        'comment' => $data->comment,
        'date' => $timestamp,
        'assignedTo' => null,
        'assignedBy' => null,

        // Neues Format.
        'event' => 'ta_request',
        'source' => 'moodle',
        'requester' => [
            'id' => $USER->id,
            'email' => $USER->email,
            'name' => fullname($USER),
        ],
        'course' => $course ? [
            'id' => $course->id,
            'fullname' => $course->fullname,
            'shortname' => $course->shortname,
        ] : null,
        'ta_request' => [
            'type' => $data->tatype,
            'topic' => $data->topic,
            'comment' => $data->comment,
        ],
        'timestamp' => $timestamp
    ];

    $headers = [
        'Content-Type: application/json'
    ];

    if (!empty($token)) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    $curl = new curl();
    $curl->post(
        $webhook,
        json_encode($payload),
        [
            'CURLOPT_HTTPHEADER' => $headers,
            'CURLOPT_TIMEOUT' => 20
        ]
    );

    redirect(new moodle_url('/'), get_string('success_ta', 'local_helpdesk'));
}

echo $OUTPUT->header();
$form->display();
echo $OUTPUT->footer();