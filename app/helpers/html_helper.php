<?php

function meta_tags($cms)
{
    $html = '<meta charset="utf-8" />';
    $html .= "\n\t" . '<meta http-equiv="X-UA-Compatible" content="IE=edge" />';
    $html .= "\n\t" . '<meta name="viewport" content="width=device-width, initial-scale=1" />';
    if (isset($cms->meta_description) && $cms->meta_description != '') {
        $html .= "\n\t" . '<meta name="description" content="' . $cms->meta_description . '"/>';
    }
    if (isset($cms->meta_keywords) && $cms->meta_keywords != '') {
        $html .= "\n\t" . '<meta name="keywords" content="' . $cms->meta_keywords . '" />';
    }
    if (isset($cms->meta_robots) && $cms->meta_robots != '') {
        $html .= "\n\t" . '<meta name="robots" content="' . $cms->meta_robots . '" />';
    }
    echo $html;
}

function google_analytics()
{
    $code = config_item('google_analytics_code');
    if (isset($code) && $code != '') {
        echo $code;
    }
}

function get_review_star($rating)
{
    $html = '<span>';
    for ($i = 1; $i <= $rating; $i++) {
        $html .= '<span class="fa fa-star star-checked"></span>';
    }
    for ($i = $rating; $i <= 5; $i++) {
        $html .= '<span class="fa fa-star"></span>';
    }
    $html .= '</span>';
    echo $html;
}


//forms
function formButton($action, $url = '', $msg = '')
{
    $html = '';
    if ($action == BUTTON_EDIT) {
        $html = '<a  href="' . $url . '" class="btn btn-md btn-primary">' . BUTTON_EDIT . '</a>';
    } elseif ($action == BUTTON_DELETE) {
        $confirm = "confirm('Are you sure want to delete $msg?')";
        $html = '<a onclick="return ' . $confirm . '" href="' . $url . '" class="btn btn-md btn-danger">' . BUTTON_DELETE . '</a>';
    } elseif ($action == BUTTON_SAVE) {
        $html = '<input type="hidden" name="submitform" id="submitform" value="submit">';
        $html .= '<button type="button" onclick="formValidate(\'form1\')" class="btn btn-primary">' . BUTTON_SAVE . '</button>';
    } elseif ($action == BUTTON_CANCEL) {
        $html = '<a  onclick="history.go(-1)" class="btn btn-md btn-danger">' . BUTTON_CANCEL . '</a>';
    }
    echo $html;
}


function formValue($key, $model = null, $default = '')
{
    $value = $default ? $default : '';
    if (!empty($_POST[$key])) {
        $value = $_POST[$key];
    } elseif (!empty($_GET[$key])) {
        $value = $_GET[$key];
    } elseif (!empty($model) && !empty($model->$key)) {
        $value = $model->$key;
    }
    return $value;
}

function formSelect(
    string $name,
    array $aOption,
    string $selectedValue,
    array $aAttribute = []
) {

    $attribute = 'id="' . $name . '"';
    foreach ($aAttribute as $property => $value) {
        $attribute .= $property . '="' . $value . '" ';
    }
    echo form_dropdown($name, $aOption, $selectedValue, $attribute);
}


function formError($field_name)
{
    echo '<div id="error_' . $field_name . '" class="error">' . form_error($field_name) . '</div>';
}


function formImage(string $name, object $aContentInfo = null, string $dir = "content", string $format  = 'image/*')
{
    $value = formValue($name, $aContentInfo);
    $validate_photo = '';
    $id = $name . '_preview';
    $old_value = $aContentInfo->$name ? $aContentInfo->$name : '';
    $attribute = array('id' =>  $id, 'width' => '150', 'height' => '150');
    $img = showImage($value, $attribute, $dir, 0, 1);
    $html = '<div class="image-upload" title="Click on image to browse image">
                <label for="' . $name . '">' . $img . '</label>
                <input type="hidden" name="old_' . $name . '" value="' . $old_value . '" />
                <input id="' . $name . '" name="' . $name . '" onchange="previewImg(this,\'' . $id . '\')" ' . $validate_photo . ' type="file" accept="' . $format . '">
                <div class="text-hint">Click on image to browse image</div>
                <div class="error" id="error_' . $name . '"></div>
            </div>';
    echo $html;
}


function formOpen(string $name, array $hidden = [], string $method = "post")
{
    $attribute = [
        "id" => $name,
        "name" => $name,
        "method" => $method,
        "class" => "form-horizontal"
    ];
    if ($method == 'post') {
        $attribute['enctype'] = "multipart/form-data";
    }
    $html = form_open(get_current_url(), $attribute);
    foreach ($hidden as $key => $value) {
        $html .= form_hidden($key, $value);
    }
    echo $html;
}


function formClose()
{
    echo "</form>";
}
