<?php
$pageTitle = __('Browse Items');
echo head(array('title'=>$pageTitle,'bodyclass' => 'items browse'));
?>

<h1><?php echo $pageTitle;?> <?php echo __('(%s total)', $total_results); ?></h1>

<nav class="items-nav navigation secondary-nav">
    <?php echo custom_public_nav_items(); ?>
</nav>

<?php
// Reuse the displayed filters, including those supplied by plugins.
$itemSearchFilters = item_search_filters();
echo $itemSearchFilters;
?>

<?php echo pagination_links(); ?>

<?php if ($total_results > 0): ?>

<?php
$sortLinks[__('Title')] = 'Dublin Core,Title';
$sortLinks[__('Creator')] = 'Dublin Core,Creator';
$sortLinks[__('Date Added')] = 'added';
$sortStyle = get_theme_option('browse_item_sort_style');
?>
<div id="sort-links">
    <?php if ($sortStyle === 'classic'): ?>
        <span class="sort-label"><?php echo __('Sort by: '); ?></span><?php echo browse_sort_links($sortLinks); ?>
    <?php else: ?>
        <?php echo maobjects_browse_sort_select($sortLinks, 'items-browse-sort-select', __('Sort items')); ?>
    <?php endif; ?>
</div>

<?php endif; ?>

<?php echo maobjects_public_facets_if_available(array('items'=>$items, 'view' => $this)); ?>

<?php // No results message: ?>
<?php if ($total_results == 0): ?>
<div class="no-results">
    <p><?php echo $itemSearchFilters
        ? __('No items match your search or filters.')
        : __('There are currently no items to display.'); ?></p>
    <?php if ($itemSearchFilters): ?>
    <p>
        <?php echo link_to_items_browse(__('Browse all items')); ?>
        &middot;
        <?php echo link_to_item_search(__('Revise your search')); ?>
    </p>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="records">
    <?php foreach (loop('items') as $item): ?>
        <?php if (get_theme_option('browse_item_style') === 'list'): ?>
            <div class="item-meta hentry list">
                <h3><?php echo link_to_item(metadata($item, array('Dublin Core', 'Title'), array('class'=>'permalink'))); ?></h3>

                <div class="item-meta-content">
                    <?php if (metadata($item, 'has thumbnail')): ?>
                        <div class="item-img">
                        <?php echo link_to_item(item_image()); ?>
                        </div>
                    <?php endif; ?>

                    <span class="item-meta-details">
                        <?php if ($creator = metadata('item', array('Dublin Core', 'Creator'))): ?>
                            <span class="item-creator"><?php echo $creator; ?></span>
                        <?php endif; ?>
                        <?php if ($date = metadata('item', array('Dublin Core', 'Date'))): ?>
                            <span class="item-date"><?php echo $date; ?></span>
                        <?php endif; ?>
                        <?php if ($description = metadata($item, array('Dublin Core', 'Description'), array('snippet'=>350))): ?>
                            <div class="item-description"><?php echo $description; ?></div>
                        <?php endif; ?>
                    </span>
                </div>
                <?php // Keep plugin-provided item content available in both browse layouts. ?>
                <?php fire_plugin_hook('public_items_browse_each', array('view' => $this, 'item' => $item)); ?>
            </div>
        <?php else: ?>
            <div class="item hentry" >
                <div class="item-meta">
                    <?php if (metadata('item', 'has files')): ?>
                        <div class="item-img"> <?php echo link_to_item(item_image()); ?> </div>
                    <?php endif; ?>

                    <h2><?php echo link_to_item(null, array('class'=>'permalink')); ?></h2>

                    <span class="item-meta-details">
                        <?php if ($creator = metadata('item', array('Dublin Core', 'Creator'))): ?>
                            <span class="item-creator"> <?php echo $creator; ?> </span>
                        <?php endif; ?>
                        <?php if ($date = metadata('item', array('Dublin Core', 'Date'))): ?>
                            <span class="item-date"><?php echo $date; ?></span>
                        <?php endif; ?>
                    </span>
                    <?php fire_plugin_hook('public_items_browse_each', array('view' => $this, 'item' =>$item)); ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php echo pagination_links(); ?>

<?php if (get_theme_option('show_outputformats') == 1): ?>
<details class="outputs">
    <summary class="outputs-label">
        <span class="outputs-icon" aria-hidden="true"></span>
        <span class="outputs-text"><?php echo __('Output Formats'); ?></span>
        <span class="outputs-caret" aria-hidden="true"></span>
    </summary>
    <div id="output-format-list" class="output-format-panel">
        <?php echo output_format_list(false); ?>
    </div>
</details>
<?php endif; ?>

<?php fire_plugin_hook('public_items_browse', array('items'=>$items, 'view' => $this)); ?>

<?php echo foot(); ?>
