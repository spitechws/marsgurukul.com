<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-graduation-cap"></i> <?php echo $title; ?> : View Details</h2>
            <p class="page-subtitle">Admission inquiry details</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-user"></i> Applicant Information
        </div>
        <div class="form-card-body">
            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Name</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php echo $aContentInfo->name;?>
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label">Mobile</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <a href="tel:<?php echo $aContentInfo->mobile;?>"><?php echo $aContentInfo->mobile;?></a>
                    </div>
                </div>
            </div>

            <div class="form-field">
                <label class="form-label">Email</label>
                <div class="form-input" style="background: #f8f9fa; cursor: default;">
                    <a href="mailto:<?php echo $aContentInfo->email;?>"><?php echo $aContentInfo->email;?></a>
                </div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Student Name</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php echo $aContentInfo->student_name;?>
                    </div>
                </div>

                <div class="form-field">
                    <label class="form-label">Gender</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php echo $aContentInfo->gender;?>
                    </div>
                </div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Class</label>
                    <div class="form-input" style="background: #f8f9fa; cursor: default;">
                        <?php echo $aContentInfo->class;?>
                    </div>
                </div>
            </div>

            <div class="form-field">
                <label class="form-label">Address</label>
                <div class="form-input" style="background: #f8f9fa; cursor: default;">
                    <?php echo $aContentInfo->address;?>
                </div>
            </div>

            <div class="form-field">
                <label class="form-label">Message</label>
                <div class="form-textarea" style="background: #f8f9fa; cursor: default; min-height: 100px;">
                    <?php echo $aContentInfo->message;?>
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
