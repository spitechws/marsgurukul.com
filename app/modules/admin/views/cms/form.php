<div class="row">
    <div>
        <div class="card">
            <div class="card-body">
                <?php show_message(); ?>
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->cms_id)) {
                    $edit_id = $aContentInfo->cms_id;
                    $activeClass = 'hide';
                }
                $attribute = [
                    "id" => "form1",
                    "method" => "post",
                    "class" => "row g-3",
                    "enctype" => "multipart/form-data"
                ];
                echo form_open('', $attribute);
                echo form_hidden('cms_id', $edit_id);
                ?>
                <fieldset>
                    <legend>Add/Edit</legend>

                    <div class="row">
                        <div class="col-md-3">
                            <?php
                            echo form_label('Image', 'image', ['class' => 'form-label']);
                            ?>
                        </div>
                        <div class="col-md-9 mt-3 ">
                            <?php formImage('image', $aContentInfo, 'content'); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <?php
                            echo form_label('Page Title', 'page_title', ['class' => 'form-label']);
                            ?>
                        </div>
                        <div class="col-md-9 mt-3 ">
                            <?php
                            $value = formValue('page_title', $aContentInfo);
                            echo form_input('page_title', $value, ['class' => 'form-control']);
                            formError('page_title');
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <?php
                            echo form_label('Short Content', 'short_content', ['class' => 'form-label']);
                            ?>
                        </div>
                        <div class="col-md-9 mt-3 ">
                            <?php
                            $value = formValue('short_content', $aContentInfo);
                            echo form_textarea('short_content', $value, ['class' => 'form-control']);
                            simple_ckeditor('short_content', '100%', '200px');
                            ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <?php
                            echo form_label('Page Content', 'page_content', ['class' => 'form-label']);
                            ?>
                        </div>
                        <div class="col-md-9 mt-3 ">
                            <?php
                            $value = formValue('page_content', $aContentInfo);
                            echo form_textarea('page_content', $value, ['class' => 'form-control']);
                            full_ckeditor('page_content', '100%', '700px');
                            ?>
                        </div>
                    </div>

                    <?php
                    if (isSuperadmin()) { ?>
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Menu Id</label>
                            </div>
                            <div class="col-md-9 mt-3 ">
                                <?php
                                $value = formValue('menu', $aContentInfo);
                                echo form_input('menu', $value, ['class' => 'form-control']);
                                formError('menu');
                                ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <?php
                                echo form_label('Meta Keywords', 'meta_keywords', ['class' => 'form-label']);
                                ?>
                            </div>
                            <div class="col-md-9 mt-3 ">
                                <?php
                                $value = formValue('meta_keywords', $aContentInfo, config_item('site_name'));
                                echo form_input('meta_keywords', $value, ['class' => 'form-control']);
                                formError('meta_keywords');
                                ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <?php
                                echo form_label('Meta Description', 'meta_description', ['class' => 'form-label']);
                                ?>
                            </div>


                            <div class="col-md-9 mt-3 ">
                                <?php
                                $value = formValue('meta_description', $aContentInfo, config_item('site_name'));
                                echo form_input('meta_description', $value, ['class' => 'form-control']);
                                formError('meta_description');
                                ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <?php
                                echo form_label('Meta Robots', 'meta_robots', ['class' => 'form-label']);
                                ?>
                            </div>


                            <div class="col-md-9 mt-3 ">
                                <?php
                                $value = formValue('meta_robots', $aContentInfo, 'index,follow');
                                echo form_input('meta_robots', $value, ['class' => 'form-control']);
                                formError('meta_robots');
                                ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>


                    <div class="col-md-9 mt-3  offset-md-3">
                        <?php
                        echo form_hidden('submitform', 'submit');
                        echo form_button(['onclick' => "formValidate('form1')", 'class' => 'btn btn-primary'], 'Save');
                        echo form_button(['onclick' => "history.go(-1)", 'class' => 'btn btn-danger btn-md'], 'Cancel');
                        ?>
                    </div>
            </div>
            </fieldset>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
</div>