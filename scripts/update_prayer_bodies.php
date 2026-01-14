<?php

/**
 * @file
 * Update body field for existing prayer nodes.
 */

use Drupal\node\Entity\Node;

// Prayer content data.
$prayers = [
  'Sign of the Cross' => 'In the Name of the Father and of the Son and the Holy Spirit. Amen.',

  "St. Faustina's Prayer for Sinners" => "O Jesus, eternal Truth, our Life, I call upon You and I beg Your mercy for poor sinners. O sweetest Heart of my Lord, full of pity and unfathomable mercy, I plead with You for poor sinners. O Most Sacred Heart, Fount of Mercy from which gush forth rays of inconceivable graces upon the entire human race, I beg of You light for poor sinners. O Jesus, be mindful of Your own bitter Passion and do not permit the loss of souls redeemed at so dear a price of Your most precious Blood. O Jesus, when I consider the great price of Your Blood, I rejoice at its immensity, for one drop alone would have been enough for the salvation of all sinners. Although sin is an abyss of wickedness and ingratitude, the price paid for us can never be equalled. Therefore, let every soul trust in the Passion of the Lord, and place its hope in His mercy. God will not deny His mercy to anyone. Heaven and earth may change, but God's mercy will never be exhausted. Oh, what immense joy burns in my heart when I contemplate Your incomprehensible goodness, O Jesus! I desire to bring all sinners to Your feet that they may glorify Your mercy throughout endless ages.\n\n(Diary of Saint Maria Faustina Kowalska, 72)",

  'You Expired, Jesus' => "You expired, Jesus, but the source of life gushed forth for souls, and the ocean of mercy opened up for the whole world. O Fount of Life, unfathomable Divine Mercy, envelop the whole world and empty Yourself out upon us.",

  'O Blood and Water' => "O Blood and Water, which gushed forth from the Heart of Jesus as a fount of mercy for us, I trust in You!\n\n(Repeat 3 times)",

  'Our Father' => "<strong>Leader:</strong> Our Father who art in heaven, hallowed be thy name, thy kingdom come, thy will be done on earth as it is in heaven.\n\n<strong>Response:</strong> Give us this day our daily bread; and forgive us our trespasses; as we forgive those who trespass against us; and lead us not into temptation but deliver us from evil. Amen.",

  'Hail Mary' => "<strong>Leader:</strong> Hail Mary full of grace, the Lord is with thee; blessed art thou among women; and blessed is the fruit of thy womb, Jesus.\n\n<strong>Response:</strong> Holy Mary, Mother of God, pray for us sinners, now and at the hour of our death. Amen.",

  "Apostles' Creed" => "<strong>Leader:</strong> I believe in God the Father almighty, Creator of heaven and earth, and in Jesus Christ, his only Son, our Lord, who was conceived by the Holy Spirit, born of the Virgin Mary, suffered under Pontius Pilate, was crucified, died and was buried; He descended into hell; on the third day He rose again from the dead; He ascended into heaven, and is seated at the right hand of God the Father Almighty; from there He will come again to judge the living and the dead.\n\n<strong>Response:</strong> I believe in the Holy Spirit, the Holy Catholic Church, the communion of the saints, the forgiveness of sins, the resurrection of the body and life everlasting. Amen.",

  'Eternal Father' => "Eternal Father, I offer You the Body and Blood, Soul and Divinity of Your dearly beloved Son, Our Lord Jesus Christ, in atonement for our sins and those of the whole world.",

  'For the Sake of His Sorrowful Passion' => "<strong>Leader:</strong> For the sake of His sorrowful Passion,\n\n<strong>Response:</strong> have mercy on us and on the whole world.",

  'Holy God' => "Holy God, Holy Mighty One, Holy Immortal One, have mercy on us and on the whole world.\n\n(Repeat 3 times)",

  'Optional Closing Prayer' => "O Greatly Merciful God, Infinite Goodness, today all mankind calls out from the abyss of its misery to Your mercy — to Your compassion, O God; and it is with its mighty voice of misery that it cries out. Gracious God, do not reject the prayer of this earth's exiles! O Lord, Goodness beyond our understanding, Who are acquainted with our misery through and through, and know that by our own power we cannot ascend to You, we implore You: anticipate us with Your grace and keep on increasing Your mercy in us, that we may faithfully do Your holy will all through our life and at death's hour. Let the omnipotence of Your mercy shield us from the darts of our salvation's enemies, that we may with confidence, as Your children, await Your [Son's] final coming — that day known to You alone. And we expect to obtain everything promised us by Jesus in spite of all our wretchedness. For Jesus is our Hope: through His merciful Heart, as through an open gate, we pass through to heaven.\n\n(Diary, 1570)",

  'Eternal God Prayer' => "Eternal God, in whom mercy is endless and the treasury of compassion inexhaustible; look kindly upon us and increase Your mercy in us, that in difficult moments we might not despair nor become despondent, but with great confidence submit ourselves to Your holy will, which is Love and Mercy itself.",
];

// Update each prayer node.
$storage = \Drupal::entityTypeManager()->getStorage('node');

foreach ($prayers as $title => $body) {
  $nodes = $storage->loadByProperties([
    'type' => 'prayer',
    'title' => $title,
  ]);

  if (!empty($nodes)) {
    $node = reset($nodes);
    $node->set('body', [
      'value' => $body,
      'format' => 'basic_html',
    ]);
    $node->save();
    echo "Updated: $title\n";
  }
  else {
    echo "Not found: $title\n";
  }
}

echo "\nDone.\n";
