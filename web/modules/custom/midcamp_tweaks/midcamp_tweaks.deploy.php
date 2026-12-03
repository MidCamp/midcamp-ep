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
  return _midcamp_tweaks_populate_menu('past-camps', [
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
  ]);
}

/**
 * Populate the Stay in touch menu with contact and subscription links.
 */
function midcamp_tweaks_deploy_populate_stay_in_touch_menu(): string {
  return _midcamp_tweaks_populate_menu('stay-in-touch', [
    'info@midcamp.org' => 'mailto:info@midcamp.org',
    'Newsletter' => 'http://eepurl.com/c4vVIP',
    'RSS feed' => 'internal:/rss.xml',
  ]);
}

/**
 * Adds links to an empty menu, in the order given.
 *
 * @param string $menu_name
 *   The menu machine name.
 * @param array<string, string> $links
 *   Link URIs keyed by title.
 *
 * @return string
 *   A status message for drush.
 */
function _midcamp_tweaks_populate_menu(string $menu_name, array $links): string {
  $storage = \Drupal::entityTypeManager()->getStorage('menu_link_content');
  if ($storage->loadByProperties(['menu_name' => $menu_name])) {
    return sprintf('The %s menu already has links; skipped.', $menu_name);
  }

  $weight = 0;
  foreach ($links as $title => $uri) {
    MenuLinkContent::create([
      'title' => (string) $title,
      'link' => ['uri' => $uri],
      'menu_name' => $menu_name,
      'weight' => $weight++,
      'expanded' => FALSE,
    ])->save();
  }

  return sprintf('Added %d links to the %s menu.', count($links), $menu_name);
}
