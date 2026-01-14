<?php

/**
 * @file
 * Add body field to prayer content type.
 */

use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;

// Check if body storage already exists
$field_storage = FieldStorageConfig::loadByName('node', 'body');
if (!$field_storage) {
  $field_storage = FieldStorageConfig::create([
    'field_name' => 'body',
    'entity_type' => 'node',
    'type' => 'text_with_summary',
    'cardinality' => 1,
  ]);
  $field_storage->save();
  echo "Created body field storage\n";
} else {
  echo "Body field storage exists\n";
}

// Check if body field exists on prayer
$field = FieldConfig::loadByName('node', 'prayer', 'body');
if (!$field) {
  $field = FieldConfig::create([
    'field_storage' => $field_storage,
    'bundle' => 'prayer',
    'label' => 'Prayer Text',
    'required' => FALSE,
    'settings' => [
      'display_summary' => FALSE,
    ],
  ]);
  $field->save();
  echo "Created body field on prayer\n";
} else {
  echo "Body field already exists on prayer\n";
}

echo "Done.\n";
