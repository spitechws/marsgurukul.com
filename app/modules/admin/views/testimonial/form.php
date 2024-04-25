<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title ?> : Manage</div>
            <div class="card-body">
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "row g-3");
                echo form_open_multipart(currentURL(), $attribute);
                echo form_hidden('id', $edit_id);
                show_message();
                ?>
                <fieldset>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="col-md-3 control-label">Image</label>

                            </div>
                        </div>
                        <div class="col-md-8">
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
                                <div class="form-text">Click on image to browse image</div>
                                <?php formError('image') ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="col-md-3 control-label">Name<span class="required">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <?php
                                $title = formValue('title', $aContentInfo);
                                ?>
                                <input id="title" name="title" validate="Required" type="text" class="form-control" value="<?php echo $title ?>">
                                <?php formError('title') ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="col-md-3 control-label">Messsage<span class="required">*</span></label>
                            </div>


                            <div class="col-md-8">
                                <?php
                                $short_content = formValue('short_content', $aContentInfo);
                                ?>
                                <textarea rows="5" id="short_content" name="short_content" validate="Required" type="text" class="form-control"><?php echo $short_content ?></textarea>
                                <?php formError('short_content') ?>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="col-md-12 text-center ">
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