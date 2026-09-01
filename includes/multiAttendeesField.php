<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly.

class MultiAttendeesField extends \FluentForm\App\Services\FormBuilder\BaseFieldManager
{
    public function __construct()
    {
        parent::__construct(
            FLUENT_BLOCK_NAME,
            'Multi-Attendees',
            ['repeat', 'attendee', 'multi'],
            'advanced'
        );
    }

    public function getComponent()
    {
        return [
            'index'       => 20, // Position in the editor
            'element'     => $this->key,
            'attributes'  => [
                'name'  => $this->key,
                'type'  => 'repeat_container', // Type
                'value' => '',
            ],
            'settings'    => [
                'container_class' => '',
                'label'           => $this->title,
                'label_placement' => 'top',
                'help_message'    => '',
                'validation_rules' => [
                    'required' => [
                        'value'   => false,
                        'message' => __('This field is required', 'text-domain'),
                    ]
                ],
                'conditional_logics' => [],
                'max_repeats' => '',
                'fields'      => [
                    [
                        'type'       => 'name',
                        'name'       => 'attendee_name',
                        'label'      => 'Name',
                        'placeholder' => 'The attendee\'s name',
                        'required'   => true,
                    ],
                    [
                        'type'       => 'email',
                        'name'       => 'attendee_email',
                        'label'      => 'Email',
                        'placeholder' => 'The attendee\'s email',
                        'required'   => true,
                    ],
                ],
            ],
            'editor_options' => [
                'title'      => $this->title . ' Field',
                'icon_class' => 'ff-icon-user',
                'template'   => 'repeatContainer',
            ],
        ];
    }

    public function generalEditorElement()
    {
        return [
            'max_repeats' => [
                'template'  => 'inputNumber',
                'label'     => 'Maximum number of participants',
                'help_text' => 'Leave blank for unlimited',
            ],
        ];
    }

    public function render($data, $form)
    {
        $data['attributes']['id'] = $this->makeElementId($data, $form);
        return (new \FluentForm\App\Services\FormBuilder\Components\RepeatContainer())->compile($data, $form);
    }
}