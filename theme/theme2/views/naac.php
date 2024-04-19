<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>



<style>
    table,
    th,
    td {
        border: 1px solid black;
    }

    .headers th {
        background-color: #212121;
        color: white;
    }
</style>
</head>

<body>

    <section>
        <div class="container mt-5 text-center">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="pt-5">National Assessment and Accreditation Council (NAAC)</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="table mt-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-12">
                    <p style="color: red; font-weight: 500;">NAAC Certificate and Year Wise Documents</p>
                </div>
                <div class="table-start">
                    <div class="row">
                        <table class="table">
                            <thead>
                                <tr class="headers">
                                    <th scope="col" class="text-center">Sl. No.</th>
                                    <th scope="col" colspan="2" class="text-center">NAAC Certificate/ Self Study Report / Annual Quality Assurance Report</th>
                                    <th scope="col" class="text-center">Downloads</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                <?php
                                $aCategory = pdfCategory('naac');
                                foreach ($aCategory as $category => $category_name) {
                                    $aFiles = get_rows('uploads', ['category' => $category, 'module' => 'naac']);
                                    if (!empty($aFiles) && is_array($aFiles)) {
                                ?>
                                        <tr class="headers">
                                            <th scope="col" colspan="4" class="text-center"><?php echo $category_name; ?></th>
                                        </tr>
                                        <?php
                                        $i = 1;
                                        foreach ($aFiles as $row) {
                                            $download_url = media_download_url($row->file_name, 'naac');
                                        ?>
                                            <tr>
                                                <th scope="row" class="text-center"><?php echo $i++ ?></th>
                                                <td colspan="2" class="text-center"><?php echo $row->title; ?></td>
                                                <td class="text-center">
                                                    <a href="<?php echo $download_url; ?>">
                                                        <i class="fa-solid fa-download text-danger"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                <?php
                                        }
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php require_once 'footer.php' ?>