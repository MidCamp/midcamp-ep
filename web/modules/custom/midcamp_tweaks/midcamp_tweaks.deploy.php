<?php

/**
 * @file
 * Deploy hooks for MidCamp tweaks.
 */

declare(strict_types=1);

use Drupal\menu_link_content\Entity\MenuLinkContent;

/**
 * Populate the Past camps menu with previous MidCamp sites.
 */
function midcamp_tweaks_deploy_populate_past_camps_menu(): string {
  $archives = [
    '2026' => 'https://www.midcamp.org/events/2026',
    '2025' => 'https://old.midcamp.org/2025.html',
    '2024' => 'https://midcamp.org/2024',
    '2023' => 'https://midcamp.org/2023',
    '2022' => 'https://www.midcamp.org/2021/article/midcamp-2022-canceled',
    '2021' => 'https://midcamp.org/2021',
    '2020' => 'https://midcamp.org/2020',
    '2019' => 'https://midcamp.org/2019',
    '2018' => 'https://midcamp.org/2018',
    '2017' => 'http://2017.midcamp.org',
    '2016' => 'http://2016.midcamp.org',
    '2015' => 'http://2015.midcamp.org',
    '2014' => 'http://2014.midcamp.org',
  ];

  $storage = \Drupal::entityTypeManager()->getStorage('menu_link_content');
  if ($storage->loadByProperties(['menu_name' => 'past-camps'])) {
    return 'Past camps menu already has links; skipped.';
  }

  $weight = 0;
  foreach ($archives as $year => $url) {
    MenuLinkContent::create([
      'title' => (string) $year,
      'link' => ['uri' => $url],
      'menu_name' => 'past-camps',
      'weight' => $weight++,
      'expanded' => FALSE,
    ])->save();
  }

  return sprintf('Added %d links to the Past camps menu.', count($archives));
}
