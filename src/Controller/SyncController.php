<?php

namespace Drupal\component_entity\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\component_entity\ComponentSyncService;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Returns responses for Component entity sync routes.
 */
class SyncController extends ControllerBase {

  /**
   * The component sync service.
   *
   * @var \Drupal\component_entity\ComponentSyncService
   */
  protected $syncService;

  /**
   * The messenger service.
   *
   * @var \Drupal\Core\Messenger\MessengerInterface
   */
  protected $messenger;

  /**
   * Constructs a SyncController object.
   *
   * @param \Drupal\component_entity\ComponentSyncService $sync_service
   *   The component sync service.
   * @param \Drupal\Core\Messenger\MessengerInterface $messenger
   *   The messenger service.
   */
  public function __construct(ComponentSyncService $sync_service, MessengerInterface $messenger) {
    $this->syncService = $sync_service;
    $this->messenger = $messenger;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('component_entity.sync'),
      $container->get('messenger')
    );
  }

  /**
   * Syncs all SDC components to component entities.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   The current request object.
   *
   * @return \Symfony\Component\HttpFoundation\RedirectResponse
   *   A redirect response.
   */
  public function syncAll(Request $request) {
    try {
      $results = $this->syncService->syncAll();

      $this->messenger->addStatus($this->t('Component sync completed. Created: @created, Updated: @updated, Skipped: @skipped, Errors: @errors', [
        '@created' => count($results['created'] ?? []),
        '@updated' => count($results['updated'] ?? []),
        '@skipped' => count($results['skipped'] ?? []),
        '@errors' => count($results['errors'] ?? []),
      ]));

      if (!empty($results['errors'])) {
        foreach ($results['errors'] as $error) {
          $this->messenger->addError($error);
        }
      }
    }
    catch (\Exception $e) {
      $this->messenger->addError($this->t('Error during sync: @message', [
        '@message' => $e->getMessage(),
      ]));
      \Drupal::logger('component_entity')->error('Sync error: @message', [
        '@message' => $e->getMessage(),
      ]);
    }

    // Redirect back to the component types list.
    return new RedirectResponse('/admin/structure/component-types');
  }

  /**
   * Syncs a single component type.
   *
   * @param string $component_id
   *   The SDC component ID.
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   The current request object.
   *
   * @return \Symfony\Component\HttpFoundation\RedirectResponse
   *   A redirect response.
   */
  public function syncComponent($component_id, Request $request) {
    try {
      $result = $this->syncService->syncComponent($component_id);

      if ($result) {
        $this->messenger->addStatus($this->t('Component @id has been synced successfully.', [
          '@id' => $component_id,
        ]));
      }
      else {
        $this->messenger->addWarning($this->t('Component @id could not be synced.', [
          '@id' => $component_id,
        ]));
      }
    }
    catch (\Exception $e) {
      $this->messenger->addError($this->t('Error syncing component @id: @message', [
        '@id' => $component_id,
        '@message' => $e->getMessage(),
      ]));
      \Drupal::logger('component_entity')->error('Sync error for @id: @message', [
        '@id' => $component_id,
        '@message' => $e->getMessage(),
      ]);
    }

    // Redirect back to the component types list.
    return new RedirectResponse('/admin/structure/component-types');
  }

}
