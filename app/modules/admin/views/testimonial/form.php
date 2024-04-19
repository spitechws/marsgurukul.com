<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading"><?php echo $title ?> : Manage</div>
            <div class="panel-body">
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
                echo form_open_multipart(get_current_url(), $attribute);
                echo form_hidden('id', $edit_id);
                show_message();
                ?>
                <fieldset>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-3 control-label">Image</label>
                                <div class="col-md-8 image-upload" name="'Click on image to browse image'">
                                    <?php
                                    $image = formValue('image', $aContentInfo);
                                    $validate_image = '';
                                    ?>
                                    <label for="image">
                                        <?php
                                        $attribute = array('id' => 'image_preview', 'width' => '150', 'height' => '150');
                                        showImage($image, $attribute);
                                        ?>
                                    </label>
                                    <input name="old_image" value="<?php echo $image ?>" />
                                    <input id="image" name="image" onchange="previewImg(this,'image_preview')" <?php echo $validate_image ?> type="file" accept="image/*">
                                    <div class="text-hint">Click on image to browse image</div>
                                    <?php formError('image') ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">Name<span class="required">*</span></label>
                        <div class="col-md-8">
                            <?php
                            $title = formValue('title', $aContentInfo);
                            ?>
                            <input id="title" name="title" validate="Required" type="text" class="form-control" value="<?php echo $title ?>">
                            <?php formError('title') ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">Messsage<span class="required">*</span></label>
                        <div class="col-md-8">
                            <?php
                            $short_content = formValue('short_content', $aContentInfo);
                            ?>
                            <textarea rows="5" id="short_content" name="short_content" validate="Required" type="text" class="form-control"><?php echo $short_content ?></textarea>
                            <?php formError('short_content') ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-3">
                            <?php formButton(BUTTON_SAVE) ?>
                            &nbsp;&nbsp;&nbsp;
                            <?php formButton(BUTTON_CANCEL) ?>
                        </div>
                    </div>
                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div><!--/.row-->