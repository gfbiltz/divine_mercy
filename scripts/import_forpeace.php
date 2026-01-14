<?php

/**
 * @file
 * Import For Peace reflection set.
 */

use Drupal\node\Entity\Node;

// For Peace reflection set - Sorrowful Mysteries meditations.
$forpeace = [
  'title' => 'For Peace',
  'type' => 16, // For Peace taxonomy term ID
  'decades' => [
    // Decade 1 - Agony in the Garden
    1 => [
      'Jesus comes with His disciples to Gethsemini: "Stay here and watch with Me while I go yonder and pray."',
      'Entering the garden with Peter James and John, Jesus prays: "My soul is sorrowful unto death."',
      'Jesus sees the sins of all mankind whose guilt He has taken upon Himself.',
      'He sees the wrath of the Father which His sufferings must appease.',
      'So great is His anguish that His sweat becomes as drops of blood falling to the ground.',
      'An angel appears from Heaven to strengthen Him.',
      'Father if it is possible let this cup pass from Me but let not My will but Yours be done.',
      'Finding the apostles asleep, He said: "Could you not watch one hour with Me."',
      'Jesus is betrayed by Judas, cruelly bound, and led away.',
      'Father by the merits of the agony of Jesus in the garden have mercy on us and on the whole world.',
    ],
    // Decade 2 - Scourging at the Pillar
    2 => [
      'Jesus is taken before the high priest where He is falsely accused, buffeted, and insulted.',
      'The Jewish leaders ask Pilate to execute Jesus.',
      'Pilate interrogates Jesus.',
      'Pilate can find no cause in Him, yet to appease the Jews he orders Him to be scourged.',
      'The scourge is made of leather thongs to which is attached drops of lead.',
      'Jesus is bound to pillars and is cruelly scourged until His whole body is covered with wounds.',
      'The lamb of God offers His suffering for the sins of mankind.',
      'Jesus suffers so much in His sacred flesh to satisfy especially for sins of the flesh.',
      'The prophecy of Isaiah is fulfilled: He was wounded for our iniquities, He was bruised for our sins.',
      'Father by the merits of Jesus in this painful scourging have mercy on us and the whole world.',
    ],
    // Decade 3 - Crowning with Thorns
    3 => [
      'Pilate asks are You a King? Jesus answers I am a king but My kingdom is not of this world.',
      'In the praetorium the soldiers place an old purple robe on Him in mockery of His claim to be a king.',
      'They fashion a Crown out of thorns and forcibly press it down on His head.',
      'In His bound hands they place a reed as a scepter in mockery of His kingship.',
      'Kneeling before Him in derision they spit on Him and cry out "Hail king of the Jews".',
      'Taking the reed from His hand they strike Him on the head, driving the thorns more deeply into His scalp.',
      'Pilate brings Jesus before the people hoping His pitiful sight will soften them. "Behold the man!"',
      'They respond urged on by the Jewish Leaders, Crucify Him! Crucify Him!',
      'Our Blessed lord submitted to this to terrible humiliation to make reparation for our pride.',
      'Father by the merits of this painful humiliation have mercy on us and the whole world.',
    ],
    // Decade 4 - Carrying the Cross
    4 => [
      'One condemned to death by crucifixion is forced to carry the patibulum to the place of execution.',
      'The suffering of Jesus is intense as the patibulum is laid on His bruised and wounded back and shoulders.',
      'Weak and exhausted from loss of blood, lack of food, loss of depth perception, Jesus falls under the weight of patibulum.',
      'Jesus meets His afflicted mother causing untold anguish in the hearts of both son and mother.',
      'The countenance of Jesus is disfigured with blood and sweat, with dust and spittle.',
      'Veronica wipes His face leaving on her veil the image of His countenance.',
      'Fearing that Jesus might die on the way, the soldiers force Simon of Cyrene to carry the patibulum behind Jesus.',
      'Jesus speaks to weeping women: "weep not for Me but for yourselves and your children." (Lk 23:28)',
      'If any one is to be My disciple let him take up his cross and follow Me.',
      'Father by the merits of the painful journey to Calvary have mercy on us and on the whole world.',
    ],
    // Decade 5 - Crucifixion
    5 => [
      'The hands and feet of Jesus are nailed to the cross in the presence of His afflicted mother.',
      'Father forgive them they know not what they do.',
      'Amen. Amen, I say to you this day you will be with Me in paradise.',
      '"Woman behold your son." (Jn 19:27) "Son behold your mother." (Jn 19:26)',
      'My God. My God why have You forsaken Me. (Psalm 22, Mt 27:46, Mk 15:34)',
      'I thirst. (Jn 19:28)',
      'It is finished. (Jn 19:30)',
      'Father into Your hands I commend My spirit.',
      'They did not break the legs of Jesus because He was already dead.',
      'His body was taken down and placed in the arms of His mother. The side of Jesus is pierced with a lance.',
    ],
  ],
];

// Create the reflection set node.
$decade_values = [];
foreach ($forpeace['decades'] as $decade_num => $reflections) {
  $decade_values[] = implode("\n", $reflections);
}

$node = Node::create([
  'type' => 'reflection_set',
  'title' => $forpeace['title'],
  'status' => 1,
  'field_reflection_type' => $forpeace['type'],
  'field_decade_reflections' => $decade_values,
]);
$node->save();

echo "Created reflection set: " . $forpeace['title'] . " (Node ID: " . $node->id() . ")\n";
