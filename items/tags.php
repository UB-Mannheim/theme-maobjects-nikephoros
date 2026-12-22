<?php
$pageTitle = __('Browse Items');
$tagCloudRoute = class_exists('AvantSearch') ? 'find' : 'items/browse';

$tagCount = count($tags);
$tagStatusForms = array();
$tagStatusCounts = array();
// Let Omeka select plural forms for every possible result count; deduplicate
// the messages instead of implementing locale-specific plural rules in JS.
for ($count = 0; $count <= $tagCount; $count++) {
    $message = __(plural('Showing %1$s matching tag of %2$s for "%3$s".', 'Showing %1$s matching tags of %2$s for "%3$s".', $count));
    $index = array_search($message, $tagStatusForms, true);
    if ($index === false) {
        $index = count($tagStatusForms);
        $tagStatusForms[] = $message;
    }
    $tagStatusCounts[] = $index;
}
$tagMessages = array(
    'all' => $tagCount ? __(plural('Showing all %s tag.', 'Showing all %s tags.', $tagCount), $tagCount) : __('No tags are available.'),
    'none' => __('No tags match "%1$s".'),
    'matches' => $tagStatusForms,
    'counts' => $tagStatusCounts,
);

echo head(array('title' => $pageTitle, 'bodyclass' => 'items tags'));
?>

<h1><?php echo $pageTitle; ?></h1>

<nav class="items-nav navigation secondary-nav">
    <?php echo public_nav_items(); ?>
</nav>

<section class="tags-page-search" aria-label="<?php echo html_escape(__('Filter tags')); ?>">
    <div class="tags-page-search-form" role="search">
        <label class="sr-only" for="tags-page-search-query"><?php echo __('Filter tags'); ?></label>
        <input
            id="tags-page-search-query"
            type="search"
            value=""
            placeholder="<?php echo html_escape(__('Filter tags')); ?>"
            aria-describedby="tags-page-search-status"
            autocomplete="off">
    </div>
    <p id="tags-page-search-status" class="tags-page-search-status" aria-live="polite"
       data-messages="<?php echo html_escape(json_encode($tagMessages)); ?>">
        <?php echo html_escape($tagMessages['all']); ?>
    </p>
</section>

<?php echo tag_cloud($tags, $tagCloudRoute); ?>

<?php echo foot(); ?>
