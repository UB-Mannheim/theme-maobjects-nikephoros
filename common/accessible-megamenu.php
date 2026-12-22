<?php
/* @var $container Zend\Navigation\Navigation */
$container = $this->container;
$layout = $this->navigation()->menu()->getUlClass();
$showChildren = (bool) get_theme_option('nav_show_levels'); // Checkbox values are stored as strings; in PHP, both "0" and 0 are false
?>
<ul class="navigation">
    <?php foreach ($container as $page): ?>
        <?php if (!$this->navigation()->accept($page)) continue; ?>
        <?php /* @var $page Zend\Navigation\Page\Mvc */ ?>
        <?php
        // A parent acts as a menu toggle only when a usable submenu will render:
        $showSubnav = false;
        if ($showChildren) {
            foreach ($page->getPages() as $child) {
                if ($this->navigation()->accept($child) && $child->get('separator') !== true) {
                    $showSubnav = true;
                    break;
                }
            }
        }
        ?>
        <li class="<?php if ($page->isActive(true)) echo 'active' ?>">
            <a href="<?php echo $showSubnav ? '#' : html_escape($page->getHref()); ?>">
                <?php echo html_escape($this->translate($page->getLabel())); ?>
            </a>
            <?php if ($showSubnav): ?>
                <div class="sub-nav first"><ul><li class="sub-nav-group">
                    <a href="<?php echo html_escape($page->getHref()); ?>" class="parent"><?php echo html_escape($this->translate($page->getLabel())); ?></a>
                    <?php echo $this->partial('sub-navigation.php', ['container'=> $container, 'children' => $page->getPages()]); ?>
                </li></ul></div>
            <?php endif; ?>
        </li>
    <?php endforeach ?>
</ul>
