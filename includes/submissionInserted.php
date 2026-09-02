<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly.

add_action('fluentform/submission_inserted', 'save_multi_attendees_as_entries', 20, 3);
function save_multi_attendees_as_entries($entryId, $formData, $form) {

    // Check if the multi_attendees field exists and contains repeat data
    if (!isset($formData[FLUENT_BLOCK_NAME]) || !is_array($formData[FLUENT_BLOCK_NAME])) {
        return;
    }

    // Get the original submission to preserve other fields
    $originalSubmission = \FluentForm\Api\Api::getFormSubmissions($form->id, [
        'include' => [$entryId],
        'per_page' => 1
    ]);

    if (empty($originalSubmission)) {
        return;
    }

    $originalSubmission = $originalSubmission[0];

    // Process each repetition in the repeat container
    foreach ($formData[FLUENT_BLOCK_NAME] as $index => $repeatedData) {
        // Skip if empty
        if (empty($repeatedData) || !is_array($repeatedData)) {
            continue;
        }

        // Prepare the submission data for this repetition
        $submissionData = [
            'form_id' => $form->id,
            'user_id' => get_current_user_id(),
            'status' => 'published',
            'response' => json_encode(array_merge(
                // Include all fields from the repetition
                $repeatedData,
                // Add metadata to identify this as an attendee entry
                [
                    'is_multi_attendee' => true,
                    'attendee_index' => $index,
                    'parent_entry_id' => $entryId,
                ],
                // Include other form fields (excluding the repeat container itself)
                array_diff_key(
                    $formData,
                    array_flip([FLUENT_BLOCK_NAME, 'action', '_wp_http_referer', '_wpnonce'])
                )
            )),
        ];

        // Insert the new submission
        $submissionModel = new \FluentForm\Framework\Database\Global\GlobalCuptobTable();
        $newEntryId = $submissionModel->insert($submissionData);

        // Trigger hooks for this new entry
        do_action('fluentform/submission_inserted', $newEntryId, json_decode($submissionData['response']), $form);
    }
}