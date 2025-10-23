<?php

namespace Drupal\custom_form_api\Plugin\rest\resource;

use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse;
use Drupal\Core\Database\Connection;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Psr\Log\LoggerInterface;
use Drupal\Core\Session\AccountProxyInterface;

/**
 * Provides a REST Resource for custom form data.
 *
 * @RestResource(
 *   id = "custom_data_resource",
 *   label = @Translation("Custom Form Data Resource"),
 *   uri_paths = {
 *     "canonical" = "/api/custom-form-data"
 *   }
 * )
 */
class CustomDataResource extends ResourceBase {

  protected $connection;
  protected $currentUser;

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    array $serializer_formats,
    LoggerInterface $logger,
    AccountProxyInterface $current_user,
    Connection $connection
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer_formats, $logger, $current_user);

    $this->connection = $connection;
    $this->currentUser = $current_user;
  }

  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->getParameter('serializer.formats'), // <- array of formats
      $container->get('logger.factory')->get('custom_form_api'),
      $container->get('current_user'),
      $container->get('database')
    );
  }

  public function get() {
    $results = $this->connection->select('custom_form_api_data', 'c')
      ->fields('c', ['id','name','email','message','created'])
      ->orderBy('id', 'ASC')
      ->range(0,50)
      ->execute()
      ->fetchAll();

    $data = [];
    foreach ($results as $row) {
      $data[] = [
        'id' => $row->id,
        'name' => $row->name,
        'email' => $row->email,
        'message' => $row->message,
        'created' => date('Y-m-d H:i:s', $row->created),
      ];
    }

    return new ResourceResponse($data);
  }

}
