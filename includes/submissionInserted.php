<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly.

add_action('fluentform/submission_inserted', 'save_multi_attendees_as_entries', 20, 3);
function save_multi_attendees_as_entries($entryId, $formData, $form) {

    if (!isset($formData[FLUENT_BLOCK_NAME]) || !is_array($formData[FLUENT_BLOCK_NAME])) {
        return;
    }

    // For each repetition, create a new submission
    foreach ($formData[FLUENT_BLOCK_NAME] as $attendee) {
        // Prepares the data for the new submission
        $newSubmissionData = [
            'form_id' => $form->id,
            'user_id' => get_current_user_id(),
            'status'  => 'published',
            'response' => json_encode([
                'attendee_name'  => $attendee['attendee_name'] ?? '',
                'attendee_email' => $attendee['attendee_email'] ?? '',
                'responsable_name' => $formData['name'] ?? '',
                'responsable_email' => $formData['email'] ?? '',
                // Adds other fields if necessary
            ]),
        ];

        //Inserts the new submission into the database
        $submissionModel = new \FluentForm\Framework\Database\Global\GlobalCuptobTable();
        $submissionModel->insert($newSubmissionData);

        // Optional: Triggers the submission_inserted hook for each new entry
        do_action('fluentform/submission_inserted', $submissionModel->insert_id, $newSubmissionData['response'], $form);
    }
}