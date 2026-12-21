<?php

require_once dirname(__FILE__) . '/functions.php';

// Let the Matomo plugin gate both JavaScript tracking and its image fallback.
add_filter('matomo_require_consent', function () { return true; });

add_filter(array('Display', 'Item', 'Item Type Metadata', 'URL'), 'make_url_link');
add_filter(array('Display', 'Item', 'Item Type Metadata', 'Link'), 'make_url_link');

function make_url_link($url)
{
    if(empty($url)) {
        return;
    }
    return '<a href="'.$url.'" target="_blank">'.$url.'</a>';
}
