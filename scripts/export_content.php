#!/usr/bin/env drush
<?php

/**
 * @file
 * Export Divine Mercy content to YAML files.
 *
 * Run with: ddev drush php:script modules/custom/divine_mercy/scripts/export_content.php
 */

use Drupal\node\Entity\Node;
use Drupal\taxonomy\Entity\Term;
use Symfony\Component\Yaml\Yaml;

$module_path = \Drupal::service('extension.list.module')->getPath('divine_mercy');
$content_path = $module_path . '/content';

// Ensure content directory exists.
if (!is_dir($content_path)) {
  mkdir($content_path, 0755, TRUE);
}

// Export taxonomy terms.
$vocabularies = ['prayer_type', 'prayer_category', 'reflection_type'];
$terms_data = [];

foreach ($vocabularies as $vid) {
  $terms = \Drupal::entityTypeManager()
    ->getStorage('taxonomy_term')
    ->loadByProperties(['vid' => $vid]);

  foreach ($terms as $term) {
    $terms_data[] = [
      'vid' => $vid,
      'name' => $term->getName(),
      'weight' => $term->getWeight(),
      'description' => $term->getDescription(),
    ];
  }
}

file_put_contents($content_path . '/taxonomy_terms.yml', Yaml::dump($terms_data, 4, 2));
echo "Exported " . count($terms_data) . " taxonomy terms.\n";

// Export nodes by content type.
$content_types = ['prayer', 'novena_day', 'prayer_collection', 'reflection_set', 'page'];
$nodes_exported = 0;

foreach ($content_types as $type) {
  $nids = \Drupal::entityTypeManager()
    ->getStorage('node')
    ->getQuery()
    ->condition('type', $type)
    ->accessCheck(FALSE)
    ->sort('nid')
    ->execute();

  $nodes_data = [];

  foreach ($nids as $nid) {
    $node = Node::load($nid);
    if (!$node) continue;

    $node_data = [
      'type' => $type,
      'title' => $node->getTitle(),
      'status' => $node->isPublished() ? 1 : 0,
    ];

    // Get body field if exists.
    if ($node->hasField('body') && !$node->get('body')->isEmpty()) {
      $body = $node->get('body')->first();
      $node_data['body'] = [
        'value' => $body->value,
        'format' => $body->format,
      ];
    }

    // Get all custom fields.
    $field_definitions = $node->getFieldDefinitions();
    foreach ($field_definitions as $field_name => $definition) {
      // Skip base fields and already handled fields.
      if (strpos($field_name, 'field_') !== 0) continue;
      if ($node->get($field_name)->isEmpty()) continue;

      $field_type = $definition->getType();
      $field_values = [];

      foreach ($node->get($field_name) as $item) {
        switch ($field_type) {
          case 'entity_reference':
            // For taxonomy references, store the term name.
            $target = $item->entity;
            if ($target) {
              $field_values[] = [
                'target_type' => $definition->getSetting('target_type'),
                'target_label' => $target->label(),
              ];
            }
            break;

          case 'text_long':
          case 'text_with_summary':
            $field_values[] = [
              'value' => $item->value,
              'format' => $item->format ?? 'basic_html',
            ];
            break;

          case 'string':
          case 'string_long':
            $field_values[] = $item->value;
            break;

          case 'integer':
            $field_values[] = (int) $item->value;
            break;

          case 'boolean':
            $field_values[] = (bool) $item->value;
            break;

          default:
            $field_values[] = $item->getValue();
        }
      }

      // Store single value directly, array for multiple.
      if (count($field_values) === 1 && !$definition->getFieldStorageDefinition()->isMultiple()) {
        $node_data[$field_name] = $field_values[0];
      } else {
        $node_data[$field_name] = $field_values;
      }
    }

    $nodes_data[] = $node_data;
    $nodes_exported++;
  }

  if (!empty($nodes_data)) {
    file_put_contents($content_path . '/nodes_' . $type . '.yml', Yaml::dump($nodes_data, 6, 2));
    echo "Exported " . count($nodes_data) . " $type nodes.\n";
  }
}

echo "\nTotal: $nodes_exported nodes exported to $content_path\n";
