<?php

namespace Drupal\component_entity\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Render\RendererInterface;
use Drupal\component_entity\Entity\ComponentEntityInterface;
use Drupal\component_entity\Entity\ComponentTypeInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Returns responses for Component entity routes.
 */
class ComponentController extends ControllerBase {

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
   * Constructs a ComponentController object.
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
   * Displays add content links for available component types.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   The current request object.
   *
   * @return array
   *   A render array for a list of the component types that can be added.
   */
  public function addPage(Request $request) {
    $build = [
      '#theme' => 'entity_add_list',
      '#bundles' => [],
      '#add_bundle_message' => $this->t('There are no component types available. @link to add a new type.', [
        '@link' => $this->l($this->t('Go to the component type creation page'), 'entity.component_type.add_form'),
      ]),
    ];

    $content = [];
    $types = $this->entityTypeManager->getStorage('component_type')->loadMultiple();

    /** @var \Drupal\component_entity\Entity\ComponentTypeInterface $type */
    foreach ($types as $type) {
      $content[$type->id()] = [
        'title' => $type->label(),
        'description' => $type->getDescription(),
        'url' => $type->toUrl('add-form'),
        'localized_options' => [],
      ];
    }

    if ($content) {
      $build['#bundles'] = $content;
    }

    return $build;
  }

  /**
   * Provides the page title for the add form.
   *
   * @param \Drupal\component_entity\Entity\ComponentTypeInterface $component_type
   *   The component type entity.
   *
   * @return string
   *   The page title.
   */
  public function addTitle(ComponentTypeInterface $component_type) {
    return $this->t('Create @name component', [
      '@name' => $component_type->label(),
    ]);
  }

  /**
   * Displays a component preview.
   *
   * @param \Drupal\component_entity\Entity\ComponentEntityInterface $component
   *   The component entity.
   *
   * @return array
   *   A render array as expected by the renderer.
   */
  public function preview(ComponentEntityInterface $component) {
    $build = [];

    $view_builder = $this->entityTypeManager->getViewBuilder('component');
    $build['component'] = $view_builder->view($component, 'full');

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
  public function previewTitle(ComponentEntityInterface $component) {
    return $this->t('Preview: @title', ['@title' => $component->label()]);
  }

  /**
   * Displays a component revision.
   *
   * @param int $component_revision
   *   The component revision ID.
   *
   * @return array
   *   A render array as expected by the renderer.
   */
  public function revisionShow($component_revision) {
    $component = $this->entityTypeManager
      ->getStorage('component')
      ->loadRevision($component_revision);

    $view_builder = $this->entityTypeManager->getViewBuilder('component');

    return $view_builder->view($component);
  }

  /**
   * Page title callback for a component revision.
   *
   * @param int $component_revision
   *   The component revision ID.
   *
   * @return string
   *   The page title.
   */
  public function revisionPageTitle($component_revision) {
    $component = $this->entityTypeManager
      ->getStorage('component')
      ->loadRevision($component_revision);

    return $this->t('Revision of %title from %date', [
      '%title' => $component->label(),
      '%date' => \Drupal::service('date.formatter')->format($component->getRevisionCreationTime()),
    ]);
  }

}
