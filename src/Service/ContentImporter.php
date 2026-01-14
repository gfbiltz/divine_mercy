<?php

namespace Drupal\divine_mercy\Service;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Extension\ModuleExtensionList;
use Drupal\node\Entity\Node;
use Drupal\taxonomy\Entity\Term;
use Symfony\Component\Yaml\Yaml;

/**
 * Service to import Divine Mercy default content.
 */
class ContentImporter {

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * The module extension list.
   *
   * @var \Drupal\Core\Extension\ModuleExtensionList
   */
  protected $moduleExtensionList;

  /**
   * Map of term names to term IDs.
   *
   * @var array
   */
  protected $termMap = [];

  /**
   * Constructs a ContentImporter object.
   */
  public function __construct(EntityTypeManagerInterface $entity_type_manager, ModuleExtensionList $module_extension_list) {
    $this->entityTypeManager = $entity_type_manager;
    $this->moduleExtensionList = $module_extension_list;
  }

  /**
   * Import all default content.
   *
   * @return array
   *   Array with counts of imported items.
   */
  public function importAll(): array {
    $results = [
      'terms' => 0,
      'nodes' => 0,
    ];

    // Import taxonomy terms first.
    $results['terms'] = $this->importTaxonomyTerms();

    // Import nodes in order of dependencies.
    $content_types = ['prayer', 'novena_day', 'reflection_set', 'prayer_collection', 'page'];
    foreach ($content_types as $type) {
      $results['nodes'] += $this->importNodes($type);
    }

    return $results;
  }

  /**
   * Import taxonomy terms from YAML file.
   *
   * @return int
   *   Number of terms imported.
   */
  protected function importTaxonomyTerms(): int {
    $file = $this->getContentPath() . '/taxonomy_terms.yml';
    if (!file_exists($file)) {
      return 0;
    }

    $terms_data = Yaml::parseFile($file);
    $count = 0;

    foreach ($terms_data as $term_data) {
      // Check if term already exists.
      $existing = $this->entityTypeManager
        ->getStorage('taxonomy_term')
        ->loadByProperties([
          'vid' => $term_data['vid'],
          'name' => $term_data['name'],
        ]);

      if (!empty($existing)) {
        $term = reset($existing);
      }
      else {
        $term = Term::create([
          'vid' => $term_data['vid'],
          'name' => $term_data['name'],
          'weight' => $term_data['weight'] ?? 0,
          'description' => $term_data['description'] ?? '',
        ]);
        $term->save();
        $count++;
      }

      // Store in map for node reference resolution.
      $this->termMap[$term_data['vid']][$term_data['name']] = $term->id();
    }

    return $count;
  }

  /**
   * Import nodes of a specific type.
   *
   * @param string $type
   *   The content type.
   *
   * @return int
   *   Number of nodes imported.
   */
  protected function importNodes(string $type): int {
    $file = $this->getContentPath() . '/nodes_' . $type . '.yml';
    if (!file_exists($file)) {
      return 0;
    }

    $nodes_data = Yaml::parseFile($file);
    $count = 0;

    foreach ($nodes_data as $node_data) {
      // Check if node already exists by title.
      $existing = $this->entityTypeManager
        ->getStorage('node')
        ->loadByProperties([
          'type' => $node_data['type'],
          'title' => $node_data['title'],
        ]);

      if (!empty($existing)) {
        continue;
      }

      // Prepare node values.
      $values = [
        'type' => $node_data['type'],
        'title' => $node_data['title'],
        'status' => $node_data['status'] ?? 1,
        'uid' => 1,
      ];

      // Handle body field.
      if (isset($node_data['body'])) {
        $values['body'] = [
          'value' => $node_data['body']['value'],
          'format' => $node_data['body']['format'] ?? 'basic_html',
        ];
      }

      // Handle custom fields.
      foreach ($node_data as $field_name => $field_value) {
        if (strpos($field_name, 'field_') !== 0) {
          continue;
        }

        $values[$field_name] = $this->processFieldValue($field_name, $field_value);
      }

      $node = Node::create($values);
      $node->save();
      $count++;
    }

    return $count;
  }

  /**
   * Process a field value, resolving references as needed.
   *
   * @param string $field_name
   *   The field name.
   * @param mixed $field_value
   *   The field value from YAML.
   *
   * @return mixed
   *   The processed field value.
   */
  protected function processFieldValue(string $field_name, $field_value) {
    // Handle single entity reference.
    if (is_array($field_value) && isset($field_value['target_type']) && $field_value['target_type'] === 'taxonomy_term') {
      return $this->resolveTermReference($field_value['target_label']);
    }

    // Handle multiple entity references.
    if (is_array($field_value) && isset($field_value[0]['target_type'])) {
      $values = [];
      foreach ($field_value as $item) {
        if ($item['target_type'] === 'taxonomy_term') {
          $values[] = $this->resolveTermReference($item['target_label']);
        }
      }
      return $values;
    }

    // Handle text fields with format.
    if (is_array($field_value) && isset($field_value['value']) && isset($field_value['format'])) {
      return [
        'value' => $field_value['value'],
        'format' => $field_value['format'],
      ];
    }

    // Handle array of text fields.
    if (is_array($field_value) && isset($field_value[0]['value'])) {
      $values = [];
      foreach ($field_value as $item) {
        $values[] = [
          'value' => $item['value'],
          'format' => $item['format'] ?? 'basic_html',
        ];
      }
      return $values;
    }

    // Return as-is for simple values.
    return $field_value;
  }

  /**
   * Resolve a taxonomy term reference by name.
   *
   * @param string $term_name
   *   The term name.
   *
   * @return int|null
   *   The term ID or null.
   */
  protected function resolveTermReference(string $term_name): ?int {
    // Search in our cached map first.
    foreach ($this->termMap as $vid => $terms) {
      if (isset($terms[$term_name])) {
        return (int) $terms[$term_name];
      }
    }

    // Fall back to database lookup.
    $terms = $this->entityTypeManager
      ->getStorage('taxonomy_term')
      ->loadByProperties(['name' => $term_name]);

    if (!empty($terms)) {
      $term = reset($terms);
      return (int) $term->id();
    }

    return NULL;
  }

  /**
   * Get the path to content files.
   *
   * @return string
   *   The content directory path.
   */
  protected function getContentPath(): string {
    return $this->moduleExtensionList->getPath('divine_mercy') . '/content';
  }

  /**
   * Check if content has already been imported.
   *
   * @return bool
   *   TRUE if content exists.
   */
  public function contentExists(): bool {
    // Check for existence of key content.
    $prayers = $this->entityTypeManager
      ->getStorage('node')
      ->loadByProperties(['type' => 'prayer']);

    return !empty($prayers);
  }

}
