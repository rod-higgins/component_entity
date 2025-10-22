<?php

namespace Drupal\component_entity\Controller;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Render\RendererInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\component_entity\Entity\ComponentEntityInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Returns responses for Component preview routes.
 */
class ComponentPreviewController extends ControllerBase {

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * The renderer service.
   *
   * @var \Drupal\Core\Render\RendererInterface
   */
  protected $renderer;

  /**
   * Constructs a ComponentPreviewController object.
   *
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager.
   * @param \Drupal\Core\Render\RendererInterface $renderer
   *   The renderer service.
   */
  public function __construct(EntityTypeManagerInterface $entity_type_manager, RendererInterface $renderer) {
    $this->entityTypeManager = $entity_type_manager;
    $this->renderer = $renderer;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('entity_type.manager'),
      $container->get('renderer')
    );
  }

  /**
   * Displays a component preview.
   *
   * @param \Drupal\component_entity\Entity\ComponentEntityInterface $component
   *   The component entity.
   *
   * @return array
   *   A render array.
   */
  public function preview(ComponentEntityInterface $component) {
    $build = [];

    $view_builder = $this->entityTypeManager->getViewBuilder('component');
    $build['component'] = $view_builder->view($component, 'full');

    $build['#attached']['library'][] = 'component_entity/preview';

    return $build;
  }

  /**
   * The title callback for the component preview route.
   *
   * @param \Drupal\component_entity\Entity\ComponentEntityInterface $component
   *   The component entity.
   *
   * @return string
   *   The page title.
   */
  public function title(ComponentEntityInterface $component) {
    return $this->t('Preview: @title', ['@title' => $component->label()]);
  }

  /**
   * Checks access for the component preview route.
   *
   * @param \Drupal\Core\Session\AccountInterface $account
   *   The current user account.
   * @param \Drupal\component_entity\Entity\ComponentEntityInterface $component
   *   The component entity.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result.
   */
  public function access(AccountInterface $account, ComponentEntityInterface $component) {
    // Check if user can view the component.
    return AccessResult::allowedIf($component->access('view', $account));
  }

}
