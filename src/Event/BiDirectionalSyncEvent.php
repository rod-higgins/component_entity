<?php

namespace Drupal\component_entity\Event;

use Symfony\Contracts\EventDispatcher\Event;
use Drupal\component_entity\Entity\ComponentTypeInterface;

/**
 * Event for bi-directional sync operations.
 */
class BiDirectionalSyncEvent extends Event {

  /**
   * Event fired before sync starts.
   */
  const PRE_SYNC = 'component_entity.bi_directional_sync.pre';

  /**
   * Event fired after sync completes.
   */
  const POST_SYNC = 'component_entity.bi_directional_sync.post';

  /**
   * The component type being synced.
   *
   * @var \Drupal\component_entity\Entity\ComponentTypeInterface
   */
  protected $componentType;

  /**
   * The operation being performed.
   *
   * @var string
   */
  protected $operation;

  /**
   * Results from the sync operation.
   *
   * @var array
   */
  protected $results;

  /**
   * Whether the sync operation has been cancelled.
   *
   * @var bool
   */
  protected $cancelled = FALSE;

  /**
   * Constructor.
   *
   * @param \Drupal\component_entity\Entity\ComponentTypeInterface $component_type
   *   The component type being synced.
   * @param string $operation
   *   The operation being performed (create, update, delete).
   * @param array $results
   *   Results from the sync operation (for post-sync events).
   */
  public function __construct(ComponentTypeInterface $component_type, $operation, array $results = []) {
    $this->componentType = $component_type;
    $this->operation = $operation;
    $this->results = $results;
  }

  /**
   * Gets the component type.
   *
   * @return \Drupal\component_entity\Entity\ComponentTypeInterface
   *   The component type entity.
   */
  public function getComponentType() {
    return $this->componentType;
  }

  /**
   * Gets the operation.
   *
   * @return string
   *   The operation name (create, update, or delete).
   */
  public function getOperation() {
    return $this->operation;
  }

  /**
   * Gets the results.
   *
   * @return array
   *   The results array containing operation outcomes.
   */
  public function getResults() {
    return $this->results;
  }

  /**
   * Sets the results.
   *
   * @param array $results
   *   The results array.
   */
  public function setResults(array $results) {
    $this->results = $results;
  }

  /**
   * Cancels the sync operation.
   */
  public function cancel() {
    $this->cancelled = TRUE;
    $this->stopPropagation();
  }

  /**
   * Checks if the sync was cancelled.
   *
   * @return bool
   *   TRUE if the sync was cancelled, FALSE otherwise.
   */
  public function isCancelled() {
    return $this->cancelled;
  }

}
