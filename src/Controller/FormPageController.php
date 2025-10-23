<?php

namespace Drupal\custom_form_api\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\custom_form_api\Form\CustomForm;

/**
 * Returns a page with the form and submissions.
 */
class FormPageController extends ControllerBase {

  /**
   * Builds the page content.
   */
  public function content() {

    // 1. Render the custom form.
    $form = \Drupal::formBuilder()->getForm(CustomForm::class);

    // 2. Fetch last 50 submissions from the database.
    $results = \Drupal::database()->select('custom_form_api_data', 'c')
      ->fields('c', ['id', 'name', 'email', 'message', 'created'])
      ->orderBy('id', 'ASC')
      ->range(0, 50)
      ->execute()
      ->fetchAll();

    // 3. Prepare a renderable array for submissions.
    $submissions = [];
    foreach ($results as $row) {
      $submissions[] = [
        'id' => $row->id,
        'name' => $row->name,
        'email' => $row->email,
        'message' => $row->message,
        'created' => date('Y-m-d H:i:s', $row->created),
      ];
    }

    // 4. Create a table render array.
    $table = [
      '#type' => 'table',
      '#header' => ['ID', 'Name', 'Email', 'Message', 'Submitted At'],
      '#rows' => array_map(function($item) {
        return [
          $item['id'],
          $item['name'],
          $item['email'],
          $item['message'],
          $item['created'],
        ];
      }, $submissions),
      '#empty' => $this->t('No submissions yet.'),
    ];

    // 5. Return the render array combining form + submissions table.
    return [
      'form' => $form,
      'submissions' => $table,
      '#attached' => [
        'library' => [
          'custom_form_api/custom_table',
        ],
      ],
    ];
  }

}
