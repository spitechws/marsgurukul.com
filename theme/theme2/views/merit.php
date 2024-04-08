<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>


<style>
    table,
    th,
    td {
        border: 1px solid black;
    }

    .headers th {
        background-color: #E41F05;
        color: white;
        font-weight: 500;
    }

    tr td a {
        text-decoration: none;
        color: rgb(230, 12, 12);
    }
</style>
</head>

<body>
    <section class="table mt-5">
        <div class="container">
            <div class="table-start">
                <div class="row">
                    <table class="table pt-5 pb-5">
                        <thead>
                            <tr class="headers">
                                <th scope="col" colspan="4" class="text-center">Subject</th>
                                <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <?php
                            if (!empty($aPDF) && is_array($aPDF)) {
                                foreach ($aPDF as $row) {
                                    $url =  media_download_url($row->file_name, 'merit_list');
                                    if ($url) {

                            ?>
                                        <tr class="headers">
                                            <td colspan="4" class="text-center"><?php echo $row->title ?></td>
                                            <td class="text-center">
                                                <a href="<?php echo $url; ?>">Click Here</a>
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