<?php

require_once dirname(__FILE__) . '/functions.php';

// Let the Matomo plugin gate both JavaScript tracking and its image fallback.
add_filter('matomo_require_consent', function () { return true; });

add_filter(array('Display', 'Item', 'Item Type Metadata', 'URL'), 'make_url_link');
add_filter(array('Display', 'Item', 'Item Type Metadata', 'Link'), 'make_url_link');

function make_url_link($url, $args = array())
{
    // Plain metadata arrives escaped (with line breaks); prefer its original text.
    $elementText = isset($args['element_text']) ? $args['element_text'] : null;
    $text = $elementText && !$elementText->isHtml() ? $elementText->getText()
        : html_entity_decode((string) $url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $href = maobjects_metadata_link_url($text);
    $label = html_escape($text);

    return $href === '' ? $label : '<a href="' . html_escape($href)
        . '" target="_blank" rel="noopener noreferrer">' . $label . '</a>';
}

/**
 * Get the navigation for items. (2. level navigation bar)
 *  - Replacing public_nav_items
 *  - Reorder entries
 *
 * @package Omeka\Function\View\Navigation
 * @uses nav()
 * @param array $navArray
 * @param int|null $maxDepth
 * @return string
 */
function custom_public_nav_items(array $navArray = null, $maxDepth = 0)
{
    if (!$navArray) {
        $navArray = array();
        if (total_records('Tag')) {
            $navArray[] = array(
                    'label' => __('Browse by Tag'),
                    'uri' => url('items/tags')
                );
        }
        $navArray[] = array(
                'label' => __('Browse All'),
                'uri' => url('/find'),
            );
    }
    return nav($navArray, 'public_navigation_items');
}
