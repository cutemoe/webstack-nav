<?php if (!isset($sidebarCollapsed)) $sidebarCollapsed = isset($_COOKIE['sidebar_collapsed']) && $_COOKIE['sidebar_collapsed'] === '1'; ?>
<div class="sidebar-menu toggle-others fixed<?php echo $sidebarCollapsed ? ' collapsed' : ''; ?>">
    <div class="sidebar-menu-inner">
        <header class="logo-env">
            <!-- logo -->
            <div class="logo">
                <img class="logo_size" src="<?php $this->options->Biglogo(); ?>" width="100%"
                     alt="<?php $this->options->IndexName(); ?>"/>
            </div>
        </header>
        <ul id="main-menu" class="main-menu mobile-is-visible">
            <?php $this->widget('Widget_Metas_Category_List')->to($categorys); ?>
            <?php while ($categorys->next()): ?>
                <?php if ($categorys->levels === 0): ?>
                    <?php $children = $categorys->getAllChildren($categorys->mid); ?>
                    <?php if (empty($children)) { ?>
                        <li>
                            <a href="<?php if ($this->is('index')): ?><?php else: ?>/<?php endif; ?>#<?php $categorys->name(); ?>"
                               class="smooth" title="<?php $categorys->name(); ?>">
                                <i class="fa fa-<?php echo str_replace('fa-', '', $categorys->slug); ?>"></i>
                                <span class="title"><?php $categorys->name(); ?></span>
                            </a>
                        </li>
                    <?php } else { ?>
                        <li>
                            <a title="<?php $categorys->name(); ?>">
                                <i class="fa fa-<?php echo str_replace('fa-', '', $categorys->slug); ?>"></i>
                                <span class="title"><?php $categorys->name(); ?></span>
                            </a>
                            <ul>
                                <?php foreach ($children as $mid) { ?>
                                    <?php $child = $categorys->getCategory($mid); ?>
                                    <li>
                                        <a href="<?php if ($this->is('index')): ?><?php else: ?>/<?php endif; ?>#<?php echo $child['name']; ?>"
                                           class="smooth" title="<?php echo $child['name']; ?>"><?php echo $child['name']; ?></a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>
                <?php endif; ?>
            <?php endwhile; ?>
            <li class="submit-tag">
                <a href="<?php $this->options->Isabout(); ?>" title="关于本站">
                    <i class="linecons-heart"></i>
                    <span class="smooth">关于本站</span>
                </a>
            </li>
        </ul>
    </div>
</div>
