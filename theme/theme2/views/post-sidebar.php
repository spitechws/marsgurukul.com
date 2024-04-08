<div class="card">
    <div class="card-title">Category</div>
    <div class="card-body">
        <ul style="background-color:gray;">
            <?php
            foreach ($aPostCategory as $row) {
                $details_url = base_url('post/?cat_id=' . $row->id);
            ?>
                <li class="card-link">
                    <a href="<?php echo $details_url; ?>"><?php echo $row->category; ?></a>
                </li>
            <?php
            }
            ?>
        </ul>
    </div>
</div>