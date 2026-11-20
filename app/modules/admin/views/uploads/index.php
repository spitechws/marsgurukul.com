<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-upload"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage PDF uploads and documents</p>
        </div>
    </div>

    <?php
    $url = $moduleUrl . '?action';
    ?>

    <div class="filter-card">
        <div class="filter-card-header"><i class="fa fa-folder"></i> Document Categories</div>
        <div class="filter-card-body">
            <div class="upload-category-grid">
                <a href="<?php echo $url ?>=general" class="upload-cat-btn <?php echo ($action === 'general') ? 'active' : ''; ?>">
                    <i class="fa fa-file-pdf-o"></i> Single PDF
                </a>
                <a href="<?php echo $url ?>=examination" class="upload-cat-btn <?php echo ($action === 'examination') ? 'active' : ''; ?>">
                    <i class="fa fa-file-text-o"></i> Examination
                </a>
                <a href="<?php echo $url ?>=class_time_table" class="upload-cat-btn <?php echo ($action === 'class_time_table') ? 'active' : ''; ?>">
                    <i class="fa fa-calendar"></i> Class Time Table
                </a>
                <a href="<?php echo $url ?>=assignment" class="upload-cat-btn <?php echo ($action === 'assignment') ? 'active' : ''; ?>">
                    <i class="fa fa-tasks"></i> Assignment
                </a>
                <a href="<?php echo $url ?>=academic_calendar" class="upload-cat-btn <?php echo ($action === 'academic_calendar') ? 'active' : ''; ?>">
                    <i class="fa fa-calendar-check-o"></i> Academic Calendar
                </a>
            </div>
        </div>
    </div>

    <style>
    .upload-category-grid {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    .upload-cat-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #f0f4f8;
        color: #05264E;
        border: 2px solid #d0d8e4;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.25s ease;
        white-space: nowrap;
    }
    .upload-cat-btn i { font-size: 16px; }
    .upload-cat-btn:hover {
        background: #05264E;
        color: #fff;
        border-color: #05264E;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(5,38,78,0.2);
    }
    .upload-cat-btn.active {
        background: #05264E;
        color: #E4C01F;
        border-color: #E4C01F;
    }
    .upload-cat-btn.active:hover {
        background: #0a3a6b;
        color: #E4C01F;
    }
    </style>

    <div style="padding-top:20px;">
        <?php require_once $view . '.php'; ?>
    </div>
</div>
