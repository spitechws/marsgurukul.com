<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-file-text"></i> <?php echo $title; ?> : View Application</h2>
            <p class="page-subtitle">Job application details</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-user"></i> Candidate Information
        </div>
        <div class="form-card-body">
            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Job Title</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php
                        $job_title = '';
                        if (isset($aContentInfo->job_title)) {
                            $job_title = $aContentInfo->job_title;
                        }
                        echo $job_title;
                        ?>
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label">Candidate Name</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php
                        $name = '';
                        if (isset($aContentInfo->name)) {
                            $name = $aContentInfo->name;
                        }
                        echo $name;
                        ?>
                    </div>
                </div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Mobile No</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php
                        $mobile = '';
                        if (isset($aContentInfo->mobile)) {
                            $mobile = $aContentInfo->mobile;
                        }
                        echo $mobile;
                        ?>
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label">Email Id</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php
                        $email = '';
                        if (isset($aContentInfo->email)) {
                            $email = $aContentInfo->email;
                        }
                        echo $email;
                        ?>
                    </div>
                </div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Applied On</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php
                        $created_date = '';
                        if (isset($aContentInfo->created_date)) {
                            $created_date = configDatetime($aContentInfo->created_date);
                        }
                        echo $created_date;
                        ?>
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label">Resume</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php
                        $resume = '';
                        if (isset($aContentInfo->resume)) {
                            $resume = $aContentInfo->resume;
                        }
                        if ($resume != '') {
                            $resume = base_url() . 'media/job_application/' . $resume;
                            echo '<a href="' . $resume . '" target="_blank" class="btn-action" style="background: #17a2b8; text-decoration: none;">';
                            echo '<i class="fa fa-download"></i> Download Resume';
                            echo '</a>';
                        } else {
                            echo '<span style="color: #999;">No Resume</span>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="history.go(-1)">
                    <i class="fa fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>
