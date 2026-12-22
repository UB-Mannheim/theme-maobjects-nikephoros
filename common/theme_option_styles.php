<?php
    $bodyBgColor = get_theme_option('body_bg_color') ?: '#FFFFFF';
    $borderColor = get_theme_option('border_color') ?: '#DEDEDE';
    ($linkColor = get_theme_option('link_color')) || ($linkColor = "#C72E2E");
    // Only emit non-negative CSS lengths; empty/invalid mobile values inherit
    // the desktop limit. Treat the previously supported "auto" as no limit.
    $normalizeHeaderImageHeight = function ($value) {
        $value = strtolower(trim((string) $value));
        if ($value === 'none' || $value === 'auto') {
            return 'none';
        }
        return preg_match('/\A(?:0|(?:\d+(?:\.\d+)?|\.\d+)(?:px|em|rem|ex|ch|cm|mm|in|pt|pc|[sld]?vh|[sld]?vw|vmin|vmax))\z/', $value)
            ? $value : null;
    };
    $headerImageHeight = $normalizeHeaderImageHeight(get_theme_option('header_image_height'));
    if ($headerImageHeight === null) {
        $headerImageHeight = 'none';
    }
    $headerImageHeightMobile = $normalizeHeaderImageHeight(get_theme_option('header_image_height_mobile'));
    $headerImagePositions = array('center' => 'center', 'flex_start' => 'top', 'flex_end' => 'bottom');
    $headerImagePosition = get_theme_option('header_image_position');
    $headerImagePosition = isset($headerImagePositions[$headerImagePosition])
        ? $headerImagePositions[$headerImagePosition] : 'center';
    $backgroundImageUrl = get_theme_option('background_image');
    $backgroundImagePosition = get_theme_option('background_image_position');
    $backgroundImageRepeat = get_theme_option('background_image_repeat');
    $backgroundImageSize = get_theme_option('background_image_size');
    $backgroundImageOpacity = get_theme_option('background_image_opacity');
    $backgroundImageDonotshowundercontent = get_theme_option('background_image_donotshowundercontent');
    $floatingHome = get_theme_option('floating_homepage');
    $isHomePage = maobjects_is_home_page(!empty($is_home_page));
    is_numeric($backgroundImageOpacity) ? $backgroundImageOpacity / 100 : 100;
    $show_element_set_headings = get_option('show_element_set_headings');
    $media_lightgallery_pdf_embed_hide_toolbar = get_theme_option( 'media_lightgallery_pdf_embed_hide_toolbar');
    $media_lightgallery_pdf_embed_hide_toolbar = get_theme_option( 'media_lightgallery_pdf_embed_hide_toolbar');
    $item_page_layout = get_theme_option( 'item_page_layout');
    switch ($item_page_layout) {
        case 'vertical':
            $item_page_layout = 'column';
            break;
        case 'horizontal':
            $item_page_layout = 'row';
            break;
        case 'vertical_rev':
            $item_page_layout = 'column-reverse';
            break;
        case 'horizontal_rev':
            $item_page_layout = 'row-reverse';
            break;
        default:
            $item_page_layout = 'column';
            break;
    }
    $item_page_layout_content_ratio = is_numeric($tmp = get_theme_option( 'item_page_layout_content_ratio')) ? $tmp : 50;
    $show_breadcrumbs = get_theme_option( 'show_breadcrumbs');
    $browse_hide_sec_nav = get_theme_option('browse_hide_sec_nav');
    $no_img_hover_effect = get_theme_option('no_img_hover_effect');
    $media_image_max_height = get_theme_option('media_image_max_height');
    $hide_item_metadata_title = get_theme_option('hide_item_metadata_title');
    $hide_exhibit_heading = get_theme_option('hide_exhibit_heading');
    $hide_exhibit_navigation = get_theme_option('hide_exhibit_navigation');
?>

<style>
    body,
    #search-form,
    #search-container input[type="text"],
    #search-container button,
    #advanced-form {
        background-color: <?php echo $bodyBgColor; ?>
    }

    header nav .navigation,
    #search-container input[type="text"],
    #search-container button,
    #search-form.closed+.search-toggle,
    #advanced-form,
    #search-filters ul li,
    #item-filters ul li,
    .element-set h2,
    #exhibit-page-navigation,
    #exhibit-pages>ul>li:not(:last-of-type),
    #exhibit-pages h4,
    table,
    th,
    td,
    .search-entry,
    .item-pagination.navigation,
    .secondary-nav ul {
        border-color: <?php echo $borderColor; ?>
    }

    a,
    .secondary-nav.navigation li.active a,
    .pagination-nav .sorting a,
    #sort-links .sorting a,
    #exhibit-pages .current a {
        color: <?php echo $linkColor; ?>;
    }

    #header-image img {
        max-height: <?php echo $headerImageHeight; ?>;
        object-position: center <?php echo $headerImagePosition; ?>;
    }

    <?php if ($headerImageHeightMobile !== null) : ?>
    @media screen and (max-width:640px) {
        #header-image img {
            max-height: <?php echo $headerImageHeightMobile; ?>;
        }
    }
    <?php endif; ?>

    /*** Close gap between metadata entries when headings are hidden ***/
    <?php if (!$show_element_set_headings) : ?>
    #wrap .element-set {
        margin-bottom: 0px;
    }
    <?php endif; ?>

    <?php if ($show_breadcrumbs) : ?>
    #simple-pages-breadcrumbs {
        display: none;
    }

    #content p + h1 {
        margin-top: unset;
    }
    <?php endif; ?>

    /*** Userdefined Backgroundimage ***/
    <?php
        $uri = maobjects_theme_upload_url('background_image');
        if ($backgroundImageUrl) :
    ?>
    body {
        background-color: transparent;
        background-image: url('<?php echo $uri; ?>');
        background-size: <?php echo $backgroundImageSize; ?>;
        background-position: <?php echo $backgroundImagePosition; ?>;
        background-repeat: <?php echo $backgroundImageRepeat; ?>;
        background-attachment: fixed;
    }

    #search-form {
        background-color: transparent;
    }

    @media screen {
        #search-form {
            background-color: transparent;
        }
        #search-container #search-form.open + button.search-toggle {
            border: none;
            background-color: transparent;
        }
    }
    <?php endif; ?>

    <?php if ($backgroundImageUrl && ($backgroundImageDonotshowundercontent == '1')) : ?>
    #wrap {
        background-color: #FFFFFF;
    }
    #wrap header, #wrap article {
        margin-left: 1.8rem;
        margin-right: 1.8rem;
    }
    <?php endif; ?>

    /*** Floating home ***/
    <?php if ($floatingHome == '1' && $isHomePage) : ?>
    body {
        justify-content: center;
    }

    #wrap {
        flex: 0 0 auto;
        width: min(100%, 1100px);
        margin: 0 auto;
    }

    footer.uma-footer.uma-footer-compact-home {
        width: min(100%, 1100px);
        margin: 0 auto;
    }

    #search-container {
        display: none;
    }
    <?php endif; ?>

    /*** Lightgallery PDF embed toolbar: ***/
    <?php if ($media_lightgallery_pdf_embed_hide_toolbar == '1') : ?>
    #wrap .lightgallery .toolbar {
        display: none;
    }

    #wrap .lightgallery #viewerContainer {
        top: auto;
    }
    <?php endif; ?>

    /*** Set item show page layout: ***/
    .show .content-container {
        flex-direction: <?php echo $item_page_layout ?>;
    }

    .show .content-container .primary-content {
        flex-basis: <?php echo $item_page_layout_content_ratio ."%" ?>;
        <?php if ($item_page_layout == 'row' || $item_page_layout == 'row-reverse') : ?>
            flex-direction: column;
        <?php endif; ?>
    }

    /* Hide Secondary Navigation */
    <?php if ($browse_hide_sec_nav == '1') : ?>
    nav.navigation.secondary-nav > ul > li {
        display: none;
    }
    <?php endif; ?>

    /* Disable Image Hover Effect */
    <?php if ($no_img_hover_effect == '1') : ?>
    #content img:hover {
        transform: none !important;
        transition: none !important;
    }
    <?php endif; ?>
    
    /* Media Image Max Height */
    <?php if ($media_image_max_height && $media_image_max_height !== '0') : ?>
    .items.show img {
        max-height: <?php echo $media_image_max_height; ?>px;
        object-fit: contain;
    }
    <?php endif; ?>

    /* Scope the item option so it cannot hide collection metadata titles. */
    <?php if ($hide_item_metadata_title == '1') : ?>
    .items.show #dublin-core-title {
        display: none;
    }
    <?php endif; ?>

    /* Exhibits: */
    <?php if ($hide_exhibit_heading == '1') : ?>
    .exhibits article h1 {
        display: none;
    }
    <?php endif; ?>
    <?php if ($hide_exhibit_navigation == '1') : ?>
    #exhibit-pages,
    #exhibit-page-navigation {
        display: none;
    }
    #exhibit-blocks {
        width: unset;
    }
    <?php endif; ?>
</style>
