<?php
function filterValue($value, $format = '')
{
    $value = trim($value);
    if ($format == 'date') {
        $value = date('Y-m-d', strtotime($value));
    }
    return $value;
}

function fileUpload($file_control, $upload_dir = 'content', $file_format = FILE_FORMAT)
{
    $old_file = 'old_' . $file_control;
    $response = ['status' => true, 'file' => $old_file];

    // Detect a real upload attempt: a file input was submitted (key present in
    // $_FILES) even if PHP rejected it (e.g. oversized -> name becomes empty).
    $attempted = isset($_FILES[$file_control]);
    $phpErr = $attempted ? (int) $_FILES[$file_control]['error'] : UPLOAD_ERR_NO_FILE;

    if ($attempted && $phpErr !== UPLOAD_ERR_NO_FILE && $phpErr !== UPLOAD_ERR_OK) {
        // Surface the actual PHP upload error instead of silently keeping the old file.
        $response['status'] = false;
        $response['file'] = uploadErrorMessage($phpErr, $file_control);
        return $response;
    }

    if ($attempted && !empty($_FILES[$file_control]['name'])) {
        $fileUpload = upload_media($file_control, $file_format, $upload_dir);
        if (isset($fileUpload['error'])) {
            $response['status'] = false;
            $response['file'] = $fileUpload['error'];
        } else {
            $response['file']  = $fileUpload['file_name'];
        }
        if (!empty($_POST[$old_file]) && !empty($fileUpload['file_name'])) {
            remove_media($old_file, $upload_dir);
        }
    } else {
        $response['file']  = isset($_POST[$old_file]) ? $_POST[$old_file] : '';
    }
    return $response;
}

/**
 * Human readable message for PHP upload error codes.
 */
function uploadErrorMessage($code, $field = 'file')
{
    $limit = ini_get('upload_max_filesize');
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return "The file is too large. Maximum allowed upload size is " . $limit . ".";
        case UPLOAD_ERR_PARTIAL:
            return "The file was only partially uploaded. Please try again.";
        case UPLOAD_ERR_NO_FILE:
            return "No file was selected.";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "Server error: missing temporary upload folder.";
        case UPLOAD_ERR_CANT_WRITE:
            return "Server error: failed to write file to disk.";
        case UPLOAD_ERR_EXTENSION:
            return "Upload blocked by a PHP extension.";
        default:
            return "Upload failed for '" . $field . "'.";
    }
}

function preventUrlDirectAccess($page_name)
{
    $aThankUPage = array(
        "thank-you-company-registration",
        "thank-you",
        "thank-you-job",
        "thank-you-registration"
    );
    if (in_array($page_name, $aThankUPage)) { // check for direct access
        $ci = &get_instance();
        $ci->db->select('*');
        $ci->db->from(tbl_prefix() . 'links');
        $ci->db->where("links", $page_name);
        $row = $ci->db->get()->row();
        if (!empty($row)) {
            $ci->db->delete(tbl_prefix() . 'links', array("id" => $row->id));
            return 1;
        } else {
            return 0;
        }
    } else {
        return 1; // allow all other pages by default
    }
}


function getFormatedDate($date, $format = '')
{
    if ($format == '') {
        $format = 'd-M-Y';
    }
    if ($date != "" && $date != "0000-00-00" && $date != "Null" && $date != "null") {
        $date = date($format, strtotime($date));
    } else {
        $date = '';
    }
    return $date;
}


function checkAdminLogin()
{
    $base_url = base_url();

    if (empty($_SESSION['aUser']->id)) {
        header("location:{$base_url}admin/");
        exit;
    }
}


function set_message($msg, $type = 's')
{
    $ci = &get_instance();
    switch ($type) {
        case "s":
            $div_class = 'bg-success';
            $icon_class = 'glyphicon-check';
            break;
        case "e":
            $div_class = 'bg-danger';
            $icon_class = 'glyphicon-exclamation-sign';
            break;
        case "w":
            $div_class = 'bg-warning';
            $icon_class = 'glyphicon-warning-sign';
            break;
        default:
            $div_class = 'bg-primary';
            $icon_class = 'glyphicon-info-sign';
            break;
    }

    $str_msg = '<div id="appMessageContainer" class="alert ' . $div_class . '" role="alert" style="display:inline-flex">';
    $str_msg .= '<span class="glyphicon ' . $icon_class . '"></span>';
    $str_msg .= '&nbsp;' . lang($msg) . '&nbsp;';
    $str_msg .= '<a class="msg-btn pull-right" onclick="removeMessage()" title="Close"><span class="glyphicon glyphicon-remove"></span></a>';
    $str_msg .= '</div>';
    $ci->session->set_userdata('msg', $str_msg);
}


function showMessage()
{
    $ci = &get_instance();
    echo $ci->session->userdata('msg');
}

function hide_message()
{
    $ci = &get_instance();
    $ci->session->unset_userdata('msg');
}

function calcutateAge($dob)
{
    $dob = date("Y-m-d", strtotime($dob));
    $dobObject = new DateTime($dob);
    $nowObject = new DateTime();
    $diff = $dobObject->diff($nowObject);
    return $diff->y;
}

function getRow($tbl_name, $aWhere = [])
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->from(tbl_prefix() . $tbl_name);
    $ci->db->where($aWhere);
    $res = $ci->db->get()->row();
    return $res;
}

function getUser($user_id)
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->from(tbl_prefix() . 'user');
    $ci->db->where('user_id', $user_id);
    $res = $ci->db->get()->row();
    return $res;
}

function simpleLog($file, $message)
{
    $logFilePath = config_item('log_path') . DIRECTORY_SEPARATOR . $file . '.log';

    // Create or append to the log file
    if (!file_exists($logFilePath)) {
        // Create the file if it doesn't exist
        file_put_contents($logFilePath, '');
    }

    // Get the current date and time
    $dateTime = date('Y-m-d H:i:s');

    // Check if the message is an array
    if (is_array($message)) {
        // Convert the array to a string representation
        $message = json_encode($message, JSON_PRETTY_PRINT);
    }

    // Format the log message
    $logMessage = "[$dateTime] $message" . PHP_EOL;

    // Write the message to the log file
    file_put_contents($logFilePath, $logMessage, FILE_APPEND);
}

function debug($arg, $is_die = true)
{
    echo "<pre>";

    if ($arg == "qry" && class_exists('CI_Controller')) {
        $ci = &get_instance();
        echo $ci->db->last_query();
    } else {
        print_r($arg);
    }

    echo "</pre>";

    if ($is_die) {
        exit;
    }
}

function selected($left, $right)
{
    if ($left == $right) {
        echo 'selected="selected"';
    }
}

function checked($left, $right)
{
    if ($left == $right) {
        echo 'checked="checked"';
    }
}

function get_active($left, $right)
{
    if ($left == $right) {
        echo 'active';
    }
}

function update_post_view($post_id)
{
    $ci = &get_instance();
    $sql = 'update ' . tbl_prefix() . 'post set view_count=view_count+1 where post_id=' . $post_id;
    $ci->db->query($sql);
}

function related_blog_list($post_id, $cat_id)
{
    $ci = &get_instance();
    $str_select = 't1.*,t2.title as category,t3.name as author_name,t3.photo as author_image,t3.quote';
    $ci->db->select($str_select);
    $ci->db->from(tbl_prefix() . 'post as t1');
    $ci->db->join(tbl_prefix() . 'post_category as t2', 't1.category_id=t2.category_id');
    $ci->db->join(tbl_prefix() . 'user as t3', 't1.created_by=t3.user_id');
    $ci->db->where('t1.post_id !=', $post_id);
    $ci->db->where('t1.category_id', $cat_id);
    $res = $ci->db->get()->result();
    return $res;
}



function get_media($media_name, $is_thumbnail = true)
{
    $image = 'default/no-image.png';
    $path = config_item('media_path') . DIRECTORY_SEPARATOR . $media_name;
    if (!is_dir($path) && file_exists($path)) {
        $image = $media_name;
    }
    $response = '<img src="' . base_url() . 'media/' . $image . '"/>';
    if ($is_thumbnail) {
        $response = '<img height="60" width="60" src="' . base_url() . 'media/' . $image . '"/>';
    }
    echo $response;
}

function  get_substring($data, $length = 0)
{
    $res_data = $data;
    if ($length > 0) {
        if ($length < strlen($data)) {    //25
            $res_data = substr($data, 0, $length - 3) . '...';
        }
    }
    return $res_data;
}

function random_string($length = 16)
{
    $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    return substr(str_shuffle($chars), 0, $length);
}


/*
  @name : upload_media : uploads media files like doc,pdf,images etc.
  @param : $file_control_name : Name of html file control name used for browsing  file
  @param : $upload_path : destination folder path
  @param : $max_size : maximum allowed size of file in kb.
  @param : $allowed_types :allowed file types like jpg|jpeg|png|pdf|docx|doc
 */

function upload_media(
    $file_control_name,
    $allowed_types = 'jpg|jpeg|png|gif|bmp|pdf|docx|doc',
    $upload_dir = '',
    $max_size = '200000'
) {
    $ci = &get_instance();
    $image_data = [];
    $upload_path = config_item('media_path') . DIRECTORY_SEPARATOR;
    if ($upload_dir != "") {
        $upload_path .= $upload_dir . '/';
    }

    if (file_exists($upload_path)) {
        chmod($upload_path, 0777);
    } else {
        mkdir($upload_path, 0777, true);
    }

    $config['upload_path'] = $upload_path;
    $config['allowed_types'] = $allowed_types;
    $config['overwrite'] = false;
    $config['max_size'] = $max_size;
    $ci->load->library('upload', $config);
    if (!$ci->upload->do_upload($file_control_name)) {
        $image_data = array('error' => $ci->upload->display_errors());
    } else {
        $image_data = $ci->upload->data();
    }
    return $image_data;
}

function file_write($file_path, $str_content)
{
    if (file_exists($file_path)) {
        chmod($file_path, 0777);
        $myfile = fopen($file_path, "w");
        fwrite($myfile, $str_content);
        fclose($myfile);
        return true;
    } else {
        return false;
    }
}


/*
  @name : remove_media : delete media files like doc,pdf,images etc.
  @param : $file_name : file name.
  @param : $dir : destination folder.
 */

function remove_media($file_name, $dir = '')
{
    $path = config_item('media_path') . DIRECTORY_SEPARATOR;
    if ($dir != '') {
        $path .= $dir . '/';
    }
    $complete_path = $path . $file_name;
    if (!is_dir($complete_path && file_exists($complete_path))) {
        chmod($complete_path, 0777);
        unlink($complete_path);
    }
}

function slug($string)
{
    // Remove special characters, punctuation, and spaces
    $string = preg_replace('/[^A-Za-z0-9-]+/', '-', $string);

    // Convert the string to lowercase
    $string = strtolower($string);

    // Remove leading and trailing hyphens
    $string = trim($string, '-');

    return $string;
}


function showImage($img_name, $attribute = [], $dir = "content", $show_path = 0, $is_return = 0)
{
    $path = config_item('media_path') . DIRECTORY_SEPARATOR;
    $src = config_item('media_url');

    $img_name = ($img_name == "") ? 'no-image.jpg' : $img_name;
    if (empty($dir)) {
        $dir = "default";
    }
    $img_name = $dir . DIRECTORY_SEPARATOR . $img_name;
    $path .= $img_name;
    if ($show_path == 1) {
        echo $path;
    }

    if (file_exists($path)) {
        $src .= $img_name;
    } else {
        $src .= 'default/no-image.jpg';
    }

    $atrbts = '';
    foreach ($attribute as $key => $value) {
        if (!empty($value)) {
            $atrbts .= $key . '="' . $value . '" ';
        }
    }
    $img = '<img src="' . $src . '" ' . $atrbts . '/>';
    if ($is_return) {
        return $img;
    } else {
        echo $img;
    }
}


function deleteMedia($table_name, $aWhere, $file_column_name, $dir = '')
{
    $row = get_row($table_name, $aWhere);
    if (isset($row->$file_column_name)) {
        $file_name = $row->$file_column_name;
        if (!empty($dir)) {
            $file_name = $dir . '/' . $file_name;
        }
        $file_path = config_item('media_path') . DIRECTORY_SEPARATOR . $file_name;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
}

function assets()
{
    echo config_item('assets');
}


function mediaUrl($file_name = "", $folder_name = "content")
{
    $url = config_item('media_url');
    if ($folder_name != "") {
        $url .= $folder_name . '/';
    }
    if ($file_name != "") {
        $url .= $file_name;
    }
    return $url;
}

function copyFolder($source, $destination)
{
    // Create the destination folder if it doesn't exist
    if (!file_exists($destination)) {
        mkdir($destination, 0777, true);
    }

    // Get a list of all files and directories in the source folder
    $files = scandir($source);

    foreach ($files as $file) {
        // Skip special entries "." and ".."
        if ($file == '.' || $file == '..') {
            continue;
        }

        $sourcePath = $source . '/' . $file;
        $destinationPath = $destination . '/' . $file;

        // If it's a directory, recursively copy its contents
        if (is_dir($sourcePath)) {
            copyFolder($sourcePath, $destinationPath);
        } else {
            // If it's a file, copy it
            copy($sourcePath, $destinationPath);
        }
    }
}

function mediaDownloadURL(string $file_name = null, string $dir = 'content')
{
    if ($file_name) {
        $path = config_item('media_path') . DIRECTORY_SEPARATOR;
        if (!empty($dir)) {
            $path .= $dir . DIRECTORY_SEPARATOR;
        }
        $path .= $file_name;
        if (file_exists($path) && !is_dir($path)) {
            return base_url('admin/media_download/' . $dir . '/?file_name=' . $file_name);
        }
    }
    return false;
}

function adminURL()
{
    return base_url('admin') . '/';
}

function siteAsset($url = '')
{
    $theme = 'theme/' . config_item('site_theme') . '/assets/';
    if (!empty($url)) {
        $theme .= $url;
    }
    return base_url($theme);
}

function checkTheme()
{
    $theme_folder = config_item('theme_path') . DIRECTORY_SEPARATOR . config_item('site_theme');
    if (!file_exists($theme_folder)) {
        debug("Theme Folder not exit, please check or change the site theme from admin > System Settings");
    }
}
function themeURL()
{
    return base_url() . 'theme/' . config_item('site_theme') . '/';
}

function modulePath($module_name, $module_directory = 'views')
{
    $path = config_item('root_path') . 'app/modules/' . $module_name . '/';
    if ($module_directory != '') {
        $path = config_item('root_path') . 'app/modules/' . $module_name . '/' . $module_directory . '/';
    }
    return $path;
}
function currentURL()
{
    return current_url() . '?' . $_SERVER['QUERY_STRING'];
}


function getGridSN()
{
    $ci = &get_instance();
    $page = 0;
    if ($ci->uri->segment(3)) {
        $page = $ci->uri->segment(3);
    }
    if ($page > 1) {
        $page = $page - 1;
    }
    if (config_item('record_limit') > 1) {
        $sn = (config_item('record_limit') * $page) + 1;
    } else {
        $sn = $page + 1;
    }
    return $sn;
}

function get_go_to_top()
{
    $html = '<!-- BackToTop Button -->
	<a href="javascript:void(0);" id="gototop" title="Scroll to Top" style="display: none;">
	<i class="fa fa-exclamation-triangle" aria-hidden="true"></i><span></span></a>
	';
    echo $html;
}

function get_breadcrumb($breadcrumb = [])
{
    $html = '<div class="col-md-23">
	<ol class="breadcrumb">
	<li><a href="' . base_url() . 'admin_dashboard/">
	<span class="glyphicon glyphicon-home"></span>
	</a>
	</li>';
    if (isset($breadcrumb) && is_array($breadcrumb) && !empty($breadcrumb)) {
        foreach ($breadcrumb as $link => $label) {
            if ($link != '') {
                $link = '<a href="' . $link . '">
				<span class="glyphicon glyphicon-arrow"></span>' . lang($label) . '
				</a>';
            } else {
                $link = '
				<span class="glyphicon glyphicon-arrow"></span>' . lang($label) . '
				';
            }
            $html .= '<li>' . $link . '</li>';
        }
    }
    $html .= '</ol></div>';
    echo $html;
}

/*
  Google Location Input
 */

function google_location_input($name, $place_holder = 'Location')
{
    $google_api_key = 'AIzaSyAS6YJIJ2OtbnFdiOsW8TC_OX9QQ_zrZl8';
    $html = '<script src="https://maps.googleapis.com/maps/api/js?libraries=places&key=' . $google_api_key . '"></script>
	<script src="' . base_url() . 'assets/js/jquery.geocomplete.min.js"></script>
	<script>
	$(function () {
		$("#' . $name . '").geocomplete({
			details: ".geo-details",
			detailsAttribute: "data-geo"
		});

	});
	</script>';
    $html .= '<input placeholder="' . lang($place_holder) . '" type="text"  name="' . $name . '" id="' . $name . '" class="form-control" />
	<div class="geo-details">
	<input type="hidden" data-geo="country" value="" name="country">
	<input type="hidden" data-geo="country_short" value="" name="country_short">
	<input type="hidden" data-geo="administrative_area_level_1" value="" name="state">
	<input type="hidden" data-geo="administrative_area_level_1_short" value="" name="state_short">
	<input type="hidden" data-geo="administrative_area_level_2" value="" name="city">
	<input type="hidden" data-geo="lat" value="" name="latitude">
	<input type="hidden" data-geo="lng" value="" name="longitude">
	</div>';
    echo $html;
}

/*
  $controls=array(from_date'=>1,'to_date'=>1,'export'=>1)
 */

function get_search_form($controls, $module_url, $search_key_place_holder = '', $is_add = 1, $add_url = 'add')
{
    $search_key = isset($_GET['search_key'])?$_GET['search_key']:'';
    $from_date = isset($_GET['from_date'])?$_GET['from_date']:'';
    $to_date = isset($_GET['to_date'])?$_GET['to_date']:'';

    if ($search_key_place_holder == '') {
        $search_key_place_holder = 'Search Here';
    }
    $search_key_place_holder = lang($search_key_place_holder);

    $html = ' <div class="col-xs-12 no-padding table-search">
	<form method="get"><div class="form-group"><div class="row">';

    $search_col = 3;
    $from_date_col = 0;
    $to_date_col = 0;

    $html .= '<div class="col-sm-' . $search_col . ' col-xs-12"><input type="text" name="search_key" placeholder="' . $search_key_place_holder . '" class="form-control" value="' . $search_key . '" title="' . $search_key_place_holder . '"></div>';

    if (isset($controls['from_date']) && $controls['from_date'] == 1) {
        $from_date_col = 1;
        $html .= '<div class="col-sm-1 col-xs-12"><input type="text" name="from_date" placeholder="' . lang('From Date') . '" class="form-control date" value="' . $from_date . '" title="' . lang('From Date') . '"></div>';
    }

    if (isset($controls['to_date']) && $controls['to_date'] == 1) {
        $to_date_col = 1;
        $html .= '<div class="col-sm-1 col-xs-12"><input type="text" name="to_date" placeholder="' . lang('To Date') . '" class="form-control date" value="' . $to_date . '" title="' . lang('To Date') . '"></div>';
    }

    $buttons_col = 11 - ($search_col + $from_date_col + $to_date_col);

    $html .= '<div class="col-sm-' . $buttons_col . ' col-xs-12 no-padding">
	<button type="submit" name="search" class="btn btn-success" title="' . lang('Search') . '">
	<i class="glyphicon glyphicon-search"></i>&nbsp;' . lang('Search') . '</button>
	<button type="button" onclick="reload()" class="btn btn-primary" title="' . lang('Reset') . '">
	<i class="glyphicon glyphicon-file"></i>&nbsp;' . lang('Reset') . '</button>';

    if (isset($controls['export']) && $controls['export'] == 1) {
        $html .= '&nbsp;<button type="button" onclick="goto(\'' . $module_url . 'export/\')" name="export" class="btn btn-danger" title="' . lang('Export') . '">
		<i class="glyphicon glyphicon-export"></i>&nbsp;' . lang('Export') . '</button>';
    }
    if ($is_add == 1) {
        $html .= '&nbsp;<button type="button" onclick="goto(\'' . $module_url . $add_url . '/\')" class="btn btn-primary" title="' . lang('Add') . '">
		<i class="glyphicon glyphicon-plus"></i>&nbsp;' . lang('Add') . '</button>';
    }
    $html .= '</div></div>';
    $html .= '</div></form></div>';
    echo $html;
}

function getNoRecord($count)
{
    $html = '<tr><td colspan="' . $count . '" class="text-center">No Records Found</td></tr>';
    echo $html;
}


function grid($row_id, $res, $header, $fields, $actions)
{
    $pages = $res->pages;
    $aData = $res->rows;
    $body = [];
    foreach ($aData as $value) {
        $tmp = [];
        for ($i = 0; $i < count($fields); $i++) {
            array_push($tmp, $value->$fields[$i]);
        }
        $body[] = array("row_id" => $value->$row_id, "data" => $tmp);
    }
    $grid = new StdClass();
    $grid->header = $header;
    $grid->body = $body;
    $grid->actions = $actions;
    $grid->footer = [];
    $grid->pages = $pages;
    return $grid;
}

//------get tabl grid view-------------------
//$aGrid={header=[],body=[],actions=[],footer=[],pages=string}
function get_grid($aGrid)
{
    $field_count = count($aGrid->header) + 2;
?>
    <div class="table-container">
        <table class="table table-bordered table-responsive">
            <thead>
                <tr>
                    <th>SN</th>
                    <?php
                    if (isset($aGrid->header) && is_array($aGrid->header) && !empty($aGrid->header)) {
                        foreach ($aGrid->header as $row) {
                    ?>
                            <th><?php echo $row; ?></th>
                    <?php
                        }
                    }
                    ?>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //debug($aGrid);
                if (isset($aGrid->body) && is_array($aGrid->body) && !empty($aGrid->body)) {
                    $i = getGridSN();
                    foreach ($aGrid->body as $row) {
                        //print_r($grid_row);
                ?>
                        <tr>
                            <!--SN-->
                            <td><?php echo $i++ ?></td>
                            <!--Body-->
                            <?php
                            foreach ($row['data'] as $key => $value) {
                                echo '<td>' . $value . '</td>';
                            }
                            ?>
                            <td>
                                <!--Actions-->
                                <?php
                                // edit
                                if (isset($aGrid->actions['edit']) && $aGrid->actions['edit'] == 1) {
                                ?>
                                    <a href="<?php echo $moduleUrl; ?>add/<?php echo $row['row_id'] ?>">
                                        <i class="glyphicon glyphicon-edit" title="Edit"></i></a>
                                <?php
                                }
                                ?>
                                <?php
                                //delete
                                if (isset($aGrid->actions['delete']) && $aGrid->actions['delete'] == 1) {
                                ?>
                                    &nbsp;|&nbsp;
                                    <a href="<?php echo $moduleUrl; ?>delete/<?php echo $row['row_id'] ?>">
                                        <i class="glyphicon glyphicon-remove" title="Delete"></i></a>
                                <?php
                                }
                                ?>
                                <?php
                                //view
                                if (isset($aGrid->actions['view']) && $aGrid->actions['view'] == 1) {
                                ?>
                                    &nbsp;|&nbsp;
                                    <a href="<?php echo $moduleUrl; ?>view/<?php echo $row['row_id'] ?>">
                                        <i class="glyphicon glyphicon-search" title="View"></i></a>
                                <?php
                                }
                                ?>
                            </td>
                        </tr>
                <?php
                    }
                } else {
                    getNoRecord($field_count);
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <?php for ($i = 0; $i < $field_count; $i++) { ?>
                        <td></td>
                    <?php } ?>
                </tr>
            </tfoot>
        </table>
        <?php
        if (isset($aGrid->pages)) {
            echo $aGrid->pages;
        }
        ?>
    <?php
}

//-----------get search view ----------------
function get_search($moduleUrl)
{
    ?>
        <div class="col-xs-12 no-padding table-search ">
            <form method="get">
                <div class="form-group">
                    <div class="col-sm-2 col-xs-12">
                        <input type="text" name="from_date" placeholder="From Date" class="form-control date" value="<?php echo set_value('from_date') ?>">
                    </div>
                    <div class="col-sm-2 col-xs-12">
                        <input type="text" name="to_date" placeholder="To Date" class="form-control date" value="<?php echo set_value('to_date') ?>">
                    </div>
                    <div class="col-sm-4 col-xs-12">
                        <input type="text" name="search_key" placeholder="Search Here" class="form-control" value="<?php echo set_value('search_key') ?>">
                    </div>
                    <div class="col-sm-4 col-xs-12 no-padding">
                        <button type="submit" name="search" class="btn btn-primary" title="Search">
                            <i class="glyphicon glyphicon-search"></i></button>

                        <button type="button" onclick="reload()" class="btn btn-primary" title="Reset">
                            <i class="glyphicon glyphicon-file"></i></button>

                        <button type="button" name="add" onclick="goto('<?php echo $moduleUrl ?>add/')" class="btn btn-success" title="Add New <?php echo $title; ?>">
                            <i class="glyphicon glyphicon-plus"></i></button>

                        <button type="button" name="delete" class="btn btn-danger" title="Delete">
                            <i class="glyphicon glyphicon-remove"></i></button>

                        <button type="button" onclick="goto('<?php echo $moduleUrl ?>export/')" name="export" class="btn btn-danger" title="Export">
                            <i class="glyphicon glyphicon-export"></i></button>
                    </div>
                </div>
            </form>
        </div>
    <?php
}


function object2Array($object)
{
    return json_decode(json_encode($object), true);
}

function isDevelopment()
{
    return ENVIRONMENT == "development";
}
