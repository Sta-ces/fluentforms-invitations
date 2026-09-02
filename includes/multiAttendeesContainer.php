<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly.

class MultiAttendeesContainer extends \FluentForm\App\Services\FormBuilder\BaseFieldManager
{
    public function __construct()
    {
        parent::__construct(
            FLUENT_BLOCK_NAME,
            'Multi-Attendees',
            ['repeat', 'attendee', 'multi'],
            'container'
        );
    }

    public function getComponent()
    {
        return [
            'index' => 20,
            'element' => $this->key,
            'attributes' => [
                'name' => $this->key,
                'type' => 'repeat_container',
            ],
            'settings' => [
                'container_class' => '',
                'label' => $this->title,
                'label_placement' => 'top',
                'help_message' => '',
                'validation_rules' => [
                    'required' => [
                        'value' => false,
                        'message' => 'This field is required',
                    ]
                ],
                'conditional_logics' => [],
                'max_repeats' => '',
                'columns' => 1,
                'column_width' => [100],
                'auto_width' => 'no',
            ],
            'editor_options' => [
                'title' => $this->title . ' Container',
                'icon_class' => 'ff-icon-user',
                'template' => 'repeatContainer',
            ],
        ];
    }

    public function generalEditorElement()
    {
        return [
            'max_repeats' => [
                'template' => 'inputNumber',
                'label' => 'Maximum number of participants',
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