<?php

declare(strict_types=1);

namespace Drupal\midcamp_tweaks\Plugin\Block;

use Drupal\config_pages\Entity\ConfigPages;
use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Menu\MenuLinkTreeInterface;
use Drupal\Core\Menu\MenuTreeParameters;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Renders the MidCamp site footer.
 *
 * Static copy lives in templates/midcamp-site-footer.html.twig. The about
 * text reuses the homepage description from the Event Details config page,
 * quick links come from the Footer menu, and archive years come from the
 * Past camps menu, so editors can manage all of these in the UI.
 */
#[Block(
  id: 'midcamp_site_footer',
  admin_label: new TranslatableMarkup('MidCamp site footer'),
  category: new TranslatableMarkup('MidCamp'),
)]
final class SiteFooterBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    private readonly MenuLinkTreeInterface $menuLinkTree,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): self {
    return new self(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('menu.link_tree'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $build = [
      '#theme' => 'midcamp_site_footer',
      '#attached' => ['library' => ['midcamp_tweaks/site-footer']],
    ];
    $cache = new CacheableMetadata();

    foreach (['menu_items' => 'footer', 'archives' => 'past-camps'] as $key => $menu_name) {
      $menu = $this->buildMenu($menu_name);
      $build['#' . $key] = $menu['#items'] ?? [];
      $cache = $cache->merge(CacheableMetadata::createFromRenderArray($menu));
    }

    $event_details = ConfigPages::config('event_details');
    if ($event_details && !$event_details->get('field_hompage_description_text')->isEmpty()) {
      $build['#about'] = $event_details->get('field_hompage_description_text')->view([
        'label' => 'hidden',
        'type' => 'text_default',
      ]);
    }
    $cache->addCacheTags(['config_pages_list']);
    if ($event_details) {
      $cache = $cache->merge(CacheableMetadata::createFromObject($event_details));
    }
    $cache->applyTo($build);

    return $build;
  }

  /**
   * Builds the top level of a menu with access checks applied.
   */
  private function buildMenu(string $menu_name): array {
    $parameters = (new MenuTreeParameters())->setMaxDepth(1)->onlyEnabledLinks();
    $tree = $this->menuLinkTree->load($menu_name, $parameters);
    $tree = $this->menuLinkTree->transform($tree, [
      ['callable' => 'menu.default_tree_manipulators:checkAccess'],
      ['callable' => 'menu.default_tree_manipulators:generateIndexAndSort'],
    ]);
    return $this->menuLinkTree->build($tree);
  }

}
