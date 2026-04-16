<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage(
        'local_helpdesk',
        get_string('pluginname', 'local_helpdesk')
    );

    $settings->add(new admin_setting_configtext(
        'local_helpdesk/webhookurl',
        get_string('webhookurl', 'local_helpdesk'),
        '',
        '',
        PARAM_URL
    ));

    $settings->add(new admin_setting_configtext(
        'local_helpdesk/webhooktoken',
        get_string('webhooktoken', 'local_helpdesk'),
        '',
        '',
        PARAM_TEXT
    ));

    $ADMIN->add('localplugins', $settings);
}