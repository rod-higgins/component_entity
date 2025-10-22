<?php

namespace Drupal\component_entity\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\component_entity\Entity\ComponentEntityInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Returns JSON responses for Component API routes.
 */
class ComponentApiController extends ControllerBase {

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs a ComponentApiController object.
   *
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager.
   */
  public function __construct(EntityTypeManagerInterface $entity_type_manager) {
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('entity_type.manager')
    );
  }

  /**
   * Returns component data as JSON.
   *
   * @param \Drupal\component_entity\Entity\ComponentEntityInterface $component
   *   The component entity.
   *
   * @return \Symfony\Component\HttpFoundation\JsonResponse
   *   The JSON response.
   */
  public function getComponent(ComponentEntityInterface $component) {
    $data = [
      'id' => $component->id(),
      'uuid' => $component->uuid(),
      'type' => $component->bundle(),
      'name' => $component->label(),
      'status' => $component->isPublished(),
      'created' => $component->getCreatedTime(),
      'changed' => $component->getChangedTime(),
    ];

    // Add field data if available.
    foreach ($component->getFieldDefinitions() as $field_name => $field_definition) {
      if ($field_definition->isComputed() || $field_name === 'id' || $field_name === 'uuid') {
        continue;
      }

      $value = $component->get($field_name)->getValue();
      if (!empty($value)) {
        $data['fields'][$field_name] = $value;
      }
    }

    return new JsonResponse($data);
  }

}
