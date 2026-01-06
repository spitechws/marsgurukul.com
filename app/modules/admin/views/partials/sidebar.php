<div class="admin-sidebar">
    <ul class="list-unstyled ps-0">
        <?php
        $aMenu = getMenu();
        $menu = isset($menu) ? $menu : 'modules';
        $currentUrl = current_url();
        
        if (isset($aMenu) && is_array($aMenu) && !empty($aMenu)) {
            foreach ($aMenu as $data) {
                $aChildMenu = $data->aModules;
                if (isset($aChildMenu) && is_array($aChildMenu) && !empty($aChildMenu)) {
                    $collapse = '';
                    $isActive = false;
                    
                    // Check if any child menu is active
                    foreach ($aChildMenu as $child) {
                        if (strpos($currentUrl, $child->url) !== false) {
                            $isActive = true;
                            $collapse = 'show';
                            break;
                        }
                    }
                    
                    if ($menu == $data->selected_id) {
                        $collapse = 'show';
                        $isActive = true;
                    }
        ?>
                    <li class="mb-1">
                        <button class="btn btn-toggle <?php echo $isActive ? 'active' : ''; ?>" 
                                data-bs-toggle="collapse" 
                                data-bs-target="#sub-item-<?php echo $data->group_id; ?>" 
                                aria-expanded="<?php echo $collapse ? 'true' : 'false'; ?>">
                            <span><?php echo $data->title; ?></span>
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </button>
                        <div class="collapse <?php echo $collapse; ?>" id="sub-item-<?php echo $data->group_id; ?>">
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                <?php
                                foreach ($aChildMenu as $data1) {
                                    $isChildActive = (strpos($currentUrl, $data1->url) !== false);
                                ?>
                                    <li>
                                        <a href="<?php echo base_url($data1->url); ?>/" 
                                           class="<?php echo $isChildActive ? 'active' : ''; ?>">
                                            <i class="bi bi-circle"></i>
                                            <span><?php echo $data1->display_name; ?></span>
                                        </a>
                                    </li>
                                <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </li>
        <?php
                }
            }
        }
        ?>

        <?php if (isSuperadmin()) { ?>
            <li class="border-top my-3"></li>
            <li class="mb-1">
                <button class="btn btn-toggle collapsed" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#sub-item-superadmin" 
                        aria-expanded="false">
                    <i class="bi bi-shield-check"></i>
                    <span>Super Admin</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </button>
                <div class="collapse" id="sub-item-superadmin">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                        <li>
                            <a href="<?php echo base_url('superadmin/'); ?>" 
                               class="<?php echo (strpos($currentUrl, 'superadmin') !== false && strpos($currentUrl, 'superadmin/category') === false && strpos($currentUrl, 'superadmin/modules') === false && strpos($currentUrl, 'superadmin/message_template') === false && strpos($currentUrl, 'superadmin/factory_reset') === false) ? 'active' : ''; ?>">
                                <i class="bi bi-circle"></i>
                                <span>System Settings</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('superadmin/category'); ?>" 
                               class="<?php echo (strpos($currentUrl, 'superadmin/category') !== false) ? 'active' : ''; ?>">
                                <i class="bi bi-circle"></i>
                                <span>Category Master</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('superadmin/modules/'); ?>" 
                               class="<?php echo (strpos($currentUrl, 'superadmin/modules') !== false) ? 'active' : ''; ?>">
                                <i class="bi bi-circle"></i>
                                <span>Modules</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('superadmin/message_template/'); ?>" 
                               class="<?php echo (strpos($currentUrl, 'superadmin/message_template') !== false) ? 'active' : ''; ?>">
                                <i class="bi bi-circle"></i>
                                <span>Message Templates</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin_user/'); ?>" 
                               class="<?php echo (strpos($currentUrl, 'admin_user') !== false) ? 'active' : ''; ?>">
                                <i class="bi bi-circle"></i>
                                <span>Users</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('superadmin/factory_reset'); ?>" 
                               class="<?php echo (strpos($currentUrl, 'superadmin/factory_reset') !== false) ? 'active' : ''; ?>">
                                <i class="bi bi-circle"></i>
                                <span>Factory Reset</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        <?php } ?>
    </ul>
</div>
