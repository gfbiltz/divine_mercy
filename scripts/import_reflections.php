<?php

/**
 * @file
 * Import Divine Mercy reflection sets from source HTML.
 *
 * Run with: ddev drush php:script web/modules/custom/divine_mercy/scripts/import_reflections.php
 */

use Drupal\node\Entity\Node;
use Drupal\taxonomy\Entity\Term;

// Path to source file.
$source_file = dirname(__FILE__) . '/source.htm';
if (!file_exists($source_file)) {
  $source_file = '/var/www/html/web/modules/custom/divine_mercy/scripts/source.htm';
}

if (!file_exists($source_file)) {
  echo "Source file not found. Please ensure dma/source/Chaplet.htm exists.\n";
  exit(1);
}

$html = file_get_contents($source_file);

// Helper function to get or create term.
function get_or_create_term($vocab, $name) {
  $terms = \Drupal::entityTypeManager()
    ->getStorage('taxonomy_term')
    ->loadByProperties(['vid' => $vocab, 'name' => $name]);

  if (!empty($terms)) {
    return reset($terms)->id();
  }

  $term = Term::create([
    'vid' => $vocab,
    'name' => $name,
  ]);
  $term->save();
  echo "  Created term: $name\n";
  return $term->id();
}

// Create reflection type terms.
echo "Creating reflection type terms...\n";
$reflection_types = [
  'events' => 'Events of the Passion',
  'suffering' => 'Suffering & Medical',
  'scriptural' => 'Scriptural',
  'scriptural_2' => 'Scriptural (Sorrowful)',
  'reparation' => 'Reparation',
  'flame_of_love' => 'Flame of Love',
  'peace' => 'For Peace',
];

foreach ($reflection_types as $key => $name) {
  get_or_create_term('reflection_type', $name);
}

// Helper to extract reflections from HTML by pattern.
function extract_reflections($html, $id_pattern, $decade_count = 5) {
  $decades = [];

  for ($d = 1; $d <= $decade_count; $d++) {
    $reflections = [];
    for ($r = 1; $r <= 10; $r++) {
      $pattern = str_replace('{D}', $d, str_replace('{R}', $r, $id_pattern));

      // Match the div with this ID and extract text content.
      if (preg_match('/<div[^>]*id=["\']' . preg_quote($pattern, '/') . '["\'][^>]*>(.*?)<\/div>/s', $html, $match)) {
        $text = strip_tags($match[1]);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);
        if (!empty($text)) {
          $reflections[] = $text;
        }
      }
    }
    if (!empty($reflections)) {
      $decades[$d] = implode("\n", $reflections);
    }
  }

  return $decades;
}

// Helper to create reflection set node.
function create_reflection_set($title, $type_name, $decades) {
  // Check if already exists.
  $existing = \Drupal::entityTypeManager()
    ->getStorage('node')
    ->loadByProperties(['type' => 'reflection_set', 'title' => $title]);

  if (!empty($existing)) {
    echo "  Skipped (exists): $title\n";
    return;
  }

  // Get reflection type term.
  $terms = \Drupal::entityTypeManager()
    ->getStorage('taxonomy_term')
    ->loadByProperties(['vid' => 'reflection_type', 'name' => $type_name]);

  $type_tid = !empty($terms) ? reset($terms)->id() : NULL;

  $decade_values = [];
  for ($i = 1; $i <= 5; $i++) {
    if (isset($decades[$i])) {
      $decade_values[] = ['value' => $decades[$i], 'format' => 'basic_html'];
    }
  }

  $node = Node::create([
    'type' => 'reflection_set',
    'title' => $title,
    'field_reflection_type' => $type_tid ? ['target_id' => $type_tid] : [],
    'field_decade_reflections' => $decade_values,
    'status' => 1,
  ]);

  $node->save();
  echo "  Created: $title (" . count($decade_values) . " decades)\n";
}

echo "\nExtracting and importing reflection sets...\n";

// Events reflections (BS11 pattern: {R}BS11{D}).
echo "\n1. Events of the Passion...\n";
$events = [];
for ($d = 1; $d <= 5; $d++) {
  $reflections = [];
  for ($r = 1; $r <= 10; $r++) {
    $pattern = $r . 'BS11' . $d;
    if (preg_match('/<div[^>]*id=["\']' . $pattern . '["\'][^>]*>(.*?)<\/div>/s', $html, $match)) {
      $text = strip_tags($match[1]);
      $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $text = preg_replace('/\s+/', ' ', $text);
      $text = trim($text);
      if (!empty($text)) {
        $reflections[] = $text;
      }
    }
  }
  if (!empty($reflections)) {
    $events[$d] = implode("\n", $reflections);
  }
}
if (!empty($events)) {
  create_reflection_set('Events of the Passion', 'Events of the Passion', $events);
}

// Suffering/Medical reflections (DF-SDPX pattern).
echo "\n2. Suffering & Medical...\n";
$suffering = [];
for ($d = 1; $d <= 5; $d++) {
  $reflections = [];
  for ($r = 1; $r <= 10; $r++) {
    $pattern = $r . 'DF-SDPX' . $d;
    if (preg_match('/<div[^>]*id=["\']' . $pattern . '["\'][^>]*>(.*?)<\/div>/s', $html, $match)) {
      $text = strip_tags($match[1]);
      $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $text = preg_replace('/\s+/', ' ', $text);
      $text = trim($text);
      if (!empty($text)) {
        $reflections[] = $text;
      }
    }
  }
  if (!empty($reflections)) {
    $suffering[$d] = implode("\n", $reflections);
  }
}
if (!empty($suffering)) {
  create_reflection_set('Suffering & Medical Reflections', 'Suffering & Medical', $suffering);
}

// Scriptural reflections (DF-SDPS pattern).
echo "\n3. Scriptural Reflections...\n";
$scriptural = [];
for ($d = 1; $d <= 5; $d++) {
  $reflections = [];
  for ($r = 1; $r <= 10; $r++) {
    $pattern = $r . 'DF-SDPS' . $d;
    if (preg_match('/<div[^>]*id=["\']' . $pattern . '["\'][^>]*>(.*?)<\/div>/s', $html, $match)) {
      $text = strip_tags($match[1]);
      $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $text = preg_replace('/\s+/', ' ', $text);
      $text = trim($text);
      if (!empty($text)) {
        $reflections[] = $text;
      }
    }
  }
  if (!empty($reflections)) {
    $scriptural[$d] = implode("\n", $reflections);
  }
}
if (!empty($scriptural)) {
  create_reflection_set('Scriptural Reflections', 'Scriptural', $scriptural);
}

// Reparation reflections (DF-REPS pattern).
echo "\n4. Reparation Prayers...\n";
$reparation = [];
for ($d = 1; $d <= 5; $d++) {
  $reflections = [];
  for ($r = 1; $r <= 10; $r++) {
    $pattern = $r . 'DF-REPS' . $d;
    if (preg_match('/<div[^>]*id=["\']' . $pattern . '["\'][^>]*>(.*?)<\/div>/s', $html, $match)) {
      $text = strip_tags($match[1]);
      $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $text = preg_replace('/\s+/', ' ', $text);
      $text = trim($text);
      if (!empty($text)) {
        $reflections[] = $text;
      }
    }
  }
  if (!empty($reflections)) {
    $reparation[$d] = implode("\n", $reflections);
  }
}
if (!empty($reparation)) {
  create_reflection_set('Reparation Prayers', 'Reparation', $reparation);
}

// Flame of Love reflections (FOL-1 pattern).
echo "\n5. Flame of Love Reflections...\n";
$fol = [];
for ($d = 1; $d <= 5; $d++) {
  $reflections = [];
  for ($r = 1; $r <= 10; $r++) {
    $pattern = $r . 'FOL-1' . $d;
    if (preg_match('/<div[^>]*id=["\']' . $pattern . '["\'][^>]*>(.*?)<\/div>/s', $html, $match)) {
      $text = strip_tags($match[1]);
      $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $text = preg_replace('/\s+/', ' ', $text);
      $text = trim($text);
      if (!empty($text)) {
        $reflections[] = $text;
      }
    }
  }
  if (!empty($reflections)) {
    $fol[$d] = implode("\n", $reflections);
  }
}
if (!empty($fol)) {
  create_reflection_set('Flame of Love Reflections', 'Flame of Love', $fol);
}

// Create the Chaplet prayer collection.
echo "\n6. Creating Chaplet Prayer Collection...\n";

$existing = \Drupal::entityTypeManager()
  ->getStorage('node')
  ->loadByProperties(['type' => 'prayer_collection', 'title' => 'Divine Mercy Chaplet']);

if (empty($existing)) {
  // Get prayer node IDs in order.
  $prayer_titles = [
    'Sign of the Cross',
    "St. Faustina's Prayer for Sinners",
    'You Expired, Jesus',
    'O Blood and Water',
    'Our Father',
    'Hail Mary',
    "Apostles' Creed",
    'Eternal Father',
    'For the Sake of His Sorrowful Passion',
    'Holy God',
    'Optional Closing Prayer',
  ];

  $prayer_refs = [];
  foreach ($prayer_titles as $title) {
    $prayers = \Drupal::entityTypeManager()
      ->getStorage('node')
      ->loadByProperties(['type' => 'prayer', 'title' => $title]);
    if (!empty($prayers)) {
      $prayer = reset($prayers);
      $prayer_refs[] = ['target_id' => $prayer->id()];
    }
  }

  $collection = Node::create([
    'type' => 'prayer_collection',
    'title' => 'Divine Mercy Chaplet',
    'body' => [
      'value' => 'The complete Divine Mercy Chaplet as revealed by Jesus to Saint Faustina. Pray on rosary beads: begin with opening prayers, then on the large beads pray "Eternal Father...", on each of the 10 small beads pray "For the sake of His sorrowful Passion...", conclude with "Holy God..." three times.',
      'format' => 'basic_html',
    ],
    'field_prayers' => $prayer_refs,
    'status' => 1,
  ]);
  $collection->save();
  echo "  Created: Divine Mercy Chaplet collection\n";
}
else {
  echo "  Skipped (exists): Divine Mercy Chaplet collection\n";
}

echo "\nMigration complete!\n";

// Summary.
$counts = [];
foreach (['prayer', 'novena_day', 'reflection_set', 'prayer_collection'] as $type) {
  $count = \Drupal::entityTypeManager()
    ->getStorage('node')
    ->getQuery()
    ->condition('type', $type)
    ->accessCheck(FALSE)
    ->count()
    ->execute();
  $counts[$type] = $count;
}

echo "\nContent summary:\n";
echo "  Prayers: {$counts['prayer']}\n";
echo "  Novena Days: {$counts['novena_day']}\n";
echo "  Reflection Sets: {$counts['reflection_set']}\n";
echo "  Prayer Collections: {$counts['prayer_collection']}\n";
