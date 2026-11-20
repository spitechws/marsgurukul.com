<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-key"></i> <?php echo $title; ?> : Permission Settings</h2>
            <p class="page-subtitle">Manage module permissions for this user</p>
        </div>
        <a href="<?php echo $moduleUrl; ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-user"></i> User: <?php echo $aContentInfo->name; ?>
        </div>
        <div class="form-card-body">
            <?php
            $attribute = array("id" => "form1", "method" => "post");
            echo form_open('', $attribute);
            ?>
            <input type="hidden" name="user_id" id="user_id" value="<?php echo $aContentInfo->user_id; ?>" />

            <div class="table-responsive">
                <table class="admin-table permission-table">
                    <thead>
                        <tr>
                            <th width="3%">#</th>
                            <th width="18%">Module</th>
                            <th>Sub-module Permissions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (isset($aUserMenu) && is_array($aUserMenu) && !empty($aUserMenu)) {
                            $i = 1;
                            $j = 0;
                            foreach ($aUserMenu as $data) {
                                $aModules = $data->aModules;
                        ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><strong><?php echo $data->title; ?></strong></td>
                                    <td style="padding: 0;">
                                        <table class="admin-table sub-permission-table">
                                            <thead>
                                                <tr>
                                                    <th width="20%">Sub-Module</th>
                                                    <th width="5%" class="text-center">Access</th>
                                                    <th width="5%" class="text-center">Add</th>
                                                    <th width="5%" class="text-center">Edit</th>
                                                    <th width="5%" class="text-center">Export</th>
                                                    <th width="5%" class="text-center">Delete</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($aModules)) {
                                                    foreach ($aModules as $data1) {
                                                        $aWhere = array("module_id" => $data1->module_id, "user_id" => $user_id);
                                                        $aPermission = get_row('user_permission', $aWhere);
                                                        $aPermission = (array) $aPermission;
                                                ?>
                                                        <input type="hidden" name="module_id[]" value="<?php echo $data1->module_id; ?>" />
                                                        <tr>
                                                            <td><?php echo $data1->title; ?></td>
                                                            <td class="text-center"><input type="checkbox" <?php checked($aPermission['view_permission'], '1'); ?> value="1" name="access<?php echo $j; ?>" id="access<?php echo $j; ?>" /></td>
                                                            <td class="text-center"><input type="checkbox" <?php checked($aPermission['add_permission'], '1'); ?> value="1" name="add<?php echo $j; ?>" id="add<?php echo $j; ?>" /></td>
                                                            <td class="text-center"><input type="checkbox" <?php checked($aPermission['edit_permission'], '1'); ?> value="1" name="edit<?php echo $j; ?>" id="edit<?php echo $j; ?>" /></td>
                                                            <td class="text-center"><input type="checkbox" <?php checked($aPermission['export_permission'], '1'); ?> value="1" name="export<?php echo $j; ?>" id="export<?php echo $j; ?>" /></td>
                                                            <td class="text-center"><input type="checkbox" <?php checked($aPermission['delete_permission'], '1'); ?> value="1" name="delete<?php echo $j; ?>" id="delete<?php echo $j; ?>" /></td>
                                                        </tr>
                                                <?php
                                                        $j++;
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    <i class="fa fa-save"></i> Save Permissions
                </button>
                <button type="button" class="btn-cancel" onclick="history.go(-1)">
                    <i class="fa fa-times"></i> Cancel
                </button>
            </div>

            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<style>
.permission-table td strong {
    color: #05264E;
    font-size: 13.5px;
}
.sub-permission-table {
    margin: 0 !important;
    border: none !important;
}
.sub-permission-table thead th {
    background: #f0f3f7 !important;
    font-size: 12px !important;
    padding: 8px 6px !important;
    border-bottom: 1px solid #e0e4ea !important;
}
.sub-permission-table tbody td {
    padding: 6px !important;
    font-size: 13px;
}
.sub-permission-table input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
    accent-color: #05264E;
}
</style>
