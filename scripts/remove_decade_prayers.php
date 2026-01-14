<?php

/**
 * @file
 * Remove Eternal Father and For the Sake prayers from the chaplet collection.
 */

use Drupal\node\Entity\Node;

// Load the prayer collection.
$storage = \Drupal::entityTypeManager()->getStorage('node');
$collections = $storage->loadByProperties([
  'type' => 'prayer_collection',
  'title' => 'Divine Mercy Chaplet',
]);

if (empty($collections)) {
  echo "Prayer collection not found.\n";
  return;
}

$collection = reset($collections);

// Get current prayers.
$current_prayers = [];
foreach ($collection->get('field_prayers') as $item) {
  $current_prayers[] = $item->target_id;
}

echo "Current prayers in collection: " . implode(', ', $current_prayers) . "\n";

// Remove node IDs 9 (Eternal Father) and 10 (For the Sake of His Sorrowful Passion).
$prayers_to_remove = [9, 10];
$new_prayers = array_filter($current_prayers, function($nid) use ($prayers_to_remove) {
  return !in_array($nid, $prayers_to_remove);
});

echo "New prayers in collection: " . implode(', ', $new_prayers) . "\n";

// Update the collection.
$collection->set('field_prayers', array_values($new_prayers));
$collection->save();

echo "Updated prayer collection - removed Eternal Father and For the Sake prayers.\n";
