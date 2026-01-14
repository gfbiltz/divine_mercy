<?php

/**
 * @file
 * Import Scriptural 2 (Sorrowful Mysteries) reflection set.
 */

use Drupal\node\Entity\Node;

// Scriptural 2 reflection set - Sorrowful Mysteries with Scripture references.
$scriptural2 = [
  'title' => 'Scriptural 2 (Sorrowful Mysteries)',
  'type' => 13, // Scriptural (Sorrowful) taxonomy term ID
  'decades' => [
    // Decade 1 - Agony in the Garden
    1 => [
      'After withdrawing about a stone\'s throw from them and kneeling, He prayed, saying, "Father, if You are willing, take this cup away from Me; still, not My will but Yours be done." (Lk 22:41-42)',
      'And to strengthen Him an angel from heaven appeared to Him. (Lk 22:43)',
      'He was in such agony and He prayed so fervently that His sweat became like drops of blood falling on the ground. (Lk 22:44)',
      'The spirit is willing, but the flesh is weak. (Mt 26:41)',
      'I cry aloud to God, cry to God to hear Me. (Ps 77:2)',
      'On the day of my distress I seek the Lord; by night My hands are raised unceasingly; I refuse to be consoled. (Ps 77:3)',
      'My eyes cannot close in sleep; I am troubled and cannot speak. (Ps 77:5)',
      'In the night I meditate in My heart; I ponder and My spirit broods. (Ps 77:7)',
      'Has God\'s love ceased forever? Has the promise failed for all ages? (Ps 77:9)',
      'Has God forgotten mercy, in anger withheld compassion? (Ps 77:10)',
    ],
    // Decade 2 - Scourging at the Pillar
    2 => [
      'With loud shouts, however, they persisted in calling for His crucifixion, and their voices prevailed. (Lk 23:23)',
      'The verdict of Pilate was that their demand should be granted. (Lk 23:24)',
      'Then Pilate took Jesus and had Him scourged. (Jn 19:1)',
      'So Pilate released the man who had been imprisoned for rebellion and murder, for whom they asked, and he handed Jesus over to them, to deal with as they wished. (Lk 23:25)',
      'How lonely she is now, the once crowded city! (La 1:1)',
      'Widowed is she who was mistress over nations. (La 1:1)',
      'The princess among the provinces has been made a toiling slave. (La 1:1)',
      'Bitterly she weeps at night, tears upon her cheeks. (La 1:2)',
      'With not one to console her of all her dear ones. (La 1:2)',
      'Her friends have all betrayed her and become her enemies. (La 1:2)',
    ],
    // Decade 3 - Crowning with Thorns
    3 => [
      'Weaving a crown out of thorns, they placed it on His head, and a reed in His right hand. (Mt 27:29)',
      'And kneeling before Him, they mocked Him, saying, "Hail, King of the Jews!" (Mt 27:29)',
      'They spat upon Him and took the reed and kept striking Him on the head. (Mt 27:30)',
      'And when they had mocked Him, they stripped Him of the cloak, dressed Him in His own clothes, and led Him off to crucify Him. (Mt 27:31)',
      'Lord, my God, I call out by day; at night I cry aloud in Your presence. (Ps 88:2)',
      'You plunged me into the bottom of the pit, into the darkness of the abyss. (Ps 88:7)',
      'All day I call on you, Lord; I stretch out My hands to You. (Ps 88:10)',
      'Why do You reject Me, Lord? Why hide Your face from Me? (Ps 88:15)',
      'All the day they surge round like a flood; from every side they close in on Me. (Ps 88:18)',
      'Because of You companions shun Me; My only friend is darkness. (Ps 88:19)',
    ],
    // Decade 4 - Carrying the Cross
    4 => [
      '"If anyone wants to be a follower of Mine, let him renounce himself." (Lk 9:23)',
      '"And take up His cross every day and follow Me." (Lk 9:23)',
      'And carrying His own cross they led Him out to crucify Him. (Jn 19:16; Mk 15:21)',
      '"And they seized on a man, Simon from Cyrene, and made him shoulder the cross and carry it behind Jesus." (Lk 23:26)',
      '"Shoulder My yoke and learn from Me." (Mt 11:29)',
      '"For I am gentle and humble in heart." (Mt 11:29)',
      '"And you will find rest for your souls. Yes, My yoke is easy and My burden light." (Mt 11:29-30)',
      '"Large numbers of people followed Him, and of women too, who mourned and lamented for Him." (Lk 23:27)',
      '"But Jesus turned to them and said, Daughters of Jerusalem, do not weep for Me; weep rather for yourselves and for your children." (Lk 23:28)',
      '"For if men use the green wood like this, what will happen when it is dry?" (Lk 23:31)',
    ],
    // Decade 5 - Crucifixion
    5 => [
      'Jesus, remember me when You come into Your kingdom. (Lk 23:42)',
      'And until the ninth hour Jesus cried out in a loud voice, "Eli, Eli, lema sabachthani?" which means, "My God, my God, why have You forsaken Me?" (Mt 27:46)',
      'Jesus cried out in a loud voice, "Father, into Your hands I commend My spirit." (Lk 23:46)',
      'And bowing His head, He handed over His Spirit. (Jn 19:30)',
      'Do not hide your face from me; do not repel your servant in anger. You are my help; do not cast me off; do not forsake me, God my savior! (Ps 27:9)',
      'But I believe I shall enjoy the Lord\'s goodness in the land of the living. (Ps 27:13)',
      'Wait for the Lord, take courage; be stouthearted, wait for the Lord! (Ps 27:14)',
      'But the souls of the just are in the hand of God, and no torment shall touch them. (Ws 3:1)',
      'They seemed, in the view of the foolish, to be dead; and their passing away was thought an affliction. (Ws 3:2)',
      'And their going from us, utter destruction; but they are in peace. (Ws 3:3)',
    ],
  ],
];

// Create the reflection set node.
$decade_values = [];
foreach ($scriptural2['decades'] as $decade_num => $reflections) {
  $decade_values[] = implode("\n", $reflections);
}

$node = Node::create([
  'type' => 'reflection_set',
  'title' => $scriptural2['title'],
  'status' => 1,
  'field_reflection_type' => $scriptural2['type'],
  'field_decade_reflections' => $decade_values,
]);
$node->save();

echo "Created reflection set: " . $scriptural2['title'] . " (Node ID: " . $node->id() . ")\n";
