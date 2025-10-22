<?php

namespace Drupal\component_entity\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Extension\ThemeHandlerInterface;
use Drupal\sdc\Plugin\Component\ComponentPluginManager;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Returns responses for Component Library routes.
 */
class ComponentLibraryController extends ControllerBase {

  /**
   * The SDC plugin manager.
   *
   * @var \Drupal\sdc\Plugin\Component\ComponentPluginManager
   */
  protected $sdcManager;

  /**
   * The module handler.
   *
   * @var \Drupal\Core\Extension\ModuleHandlerInterface
   */
  protected $moduleHandler;

  /**
   * The theme handler.
   *
   * @var \Drupal\Core\Extension\ThemeHandlerInterface
   */
  protected $themeHandler;

  /**
   * Constructs a ComponentLibraryController object.
   *
   * @param \Drupal\sdc\Plugin\Component\ComponentPluginManager $sdc_manager
   *   The SDC plugin manager.
   * @param \Drupal\Core\Extension\ModuleHandlerInterface $module_handler
   *   The module handler.
   * @param \Drupal\Core\Extension\ThemeHandlerInterface $theme_handler
   *   The theme handler.
   */
  public function __construct(ComponentPluginManager $sdc_manager, ModuleHandlerInterface $module_handler, ThemeHandlerInterface $theme_handler) {
    $this->sdcManager = $sdc_manager;
    $this->moduleHandler = $module_handler;
    $this->themeHandler = $theme_handler;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('plugin.manager.sdc'),
      $container->get('module_handler'),
      $container->get('theme_handler')
    );
  }

  /**
   * Displays the component library overview.
   *
   * @return array
   *   A render array.
   */
  public function overview() {
    $components = [];

    // Get all SDC components.
    $definitions = $this->sdcManager->getAllComponents();

    foreach ($definitions as $plugin_id => $definition) {
      $components[] = [
        'id' => $plugin_id,
        'name' => $definition['name'] ?? $plugin_id,
        'description' => $definition['description'] ?? '',
        'group' => $definition['group'] ?? $this->t('Other'),
        'provider' => $definition['provider'] ?? '',
        'status' => $definition['status'] ?? 'available',
      ];
    }

    // Sort by group then name.
    usort($components, function ($a, $b) {
      $group_cmp = strcmp($a['group'], $b['group']);
      if ($group_cmp !== 0) {
        return $group_cmp;
      }
      return strcmp($a['name'], $b['name']);
    });

    $build = [
      '#type' => 'container',
      '#attributes' => ['class' => ['component-library-overview']],
    ];

    $build['intro'] = [
      '#markup' => '<p>' . $this->t('This page shows all available Single Directory Components (SDC) discovered in your Drupal installation.') . '</p>',
    ];

    $build['table'] = [
      '#type' => 'table',
      '#header' => [
        $this->t('Component ID'),
        $this->t('Name'),
        $this->t('Description'),
        $this->t('Group'),
        $this->t('Provider'),
        $this->t('Status'),
      ],
      '#rows' => [],
      '#empty' => $this->t('No components found.'),
    ];

    foreach ($components as $component) {
      $build['table']['#rows'][] = [
        $component['id'],
        $component['name'],
        $component['description'],
        $component['group'],
        $component['provider'],
        $component['status'],
      ];
    }

    return $build;
  }

}
