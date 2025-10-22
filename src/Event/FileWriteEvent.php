<?php

namespace Drupal\component_entity\Event;

use Symfony\Contracts\EventDispatcher\Event;

/**
 * Event for file write operations.
 */
class FileWriteEvent extends Event {

  /**
   * Event fired when a file is written.
   */
  const FILE_WRITTEN = 'component_entity.file.written';

  /**
   * Event fired when a file is deleted.
   */
  const FILE_DELETED = 'component_entity.file.deleted';

  /**
   * The file path being written or deleted.
   *
   * @var string
   */
  protected $filePath;

  /**
   * The content to be written to the file.
   *
   * @var string
   */
  protected $content;

  /**
   * Options for the file write operation.
   *
   * @var array
   */
  protected $options;

  /**
   * Constructor.
   *
   * @param string $file_path
   *   The file path.
   * @param string $content
   *   The file content.
   * @param array $options
   *   Write options.
   */
  public function __construct($file_path, $content, array $options = []) {
    $this->filePath = $file_path;
    $this->content = $content;
    $this->options = $options;
  }

  /**
   * Gets the file path.
   *
   * @return string
   *   The file path.
   */
  public function getFilePath() {
    return $this->filePath;
  }

  /**
   * Gets the content.
   *
   * @return string
   *   The file content.
   */
  public function getContent() {
    return $this->content;
  }

  /**
   * Gets the options.
   *
   * @return array
   *   The write options array.
   */
  public function getOptions() {
    return $this->options;
  }

}
