<?php $navShowLevels = (bool) get_theme_option('nav_show_levels'); ?>
    <ul>
        <?php foreach ($children as $child): ?>
            <?php if (!$this->navigation()->accept($child)) continue; ?>
            <?php if ($child->get("separator") === true): ?>
                <li class="divider"></li>
            <?php
                continue;
            endif;
            ?>

            <?php
            // Render the child's own link even if none of its descendants can be shown. Only add a nested list when it has a usable page link.
            $showSubnav = false;
            if ($navShowLevels) {
                foreach ($child->getPages() as $grandChild) {
                    if ($this->navigation()->accept($grandChild) && $grandChild->get('separator') !== true) {
                        $showSubnav = true;
                        break;
                    }
                }
            }
            ?>
            <li class="<?php if ($child->isActive(true)) echo ' active' ?>">
                <a
                    href="<?php echo html_escape($child->getHref()); ?>"
                    <?php if ($child->getTarget() != ""): ?>
                        target="<?php echo html_escape($child->getTarget()); ?>"
                    <?php endif; ?>
                    >
                    <?php if ($child->get("icon") !== ""): ?>
                        <span class="<?php echo html_escape($child->get("icon")); ?>"></span>
                    <?php endif; ?>
                    <?php echo html_escape($this->translate($child->getLabel())); ?>
                </a>
                <?php if ($showSubnav): ?>
                    <?php echo $this->partial('sub-navigation.php', ['container'=> $container, 'children' => $child->getPages()]); ?>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
