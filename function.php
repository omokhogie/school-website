<?php

function path($type)
{

    switch ($type['type']) {
        case "application/pdf";
        case "application/vnd.openxmlformats-officedocument.wordprocessingml.document";
            if (is_uploaded_file($type["tmp_name"])) {
                $name = "doc" . $type["name"] . time();
                $ext = pathinfo($type["name"], PATHINFO_EXTENSION);
                $fullname = $name . "." . $ext;
                $fileupload = move_uploaded_file($type["tmp_name"], "pdf/$fullname");
                if ($fileupload) {
                    return "pdf/" . $fullname;
                } else {
                    return null;
                }
            }



            break;
        default:
    }
};
function image($type)
{
    switch ($type["type"]) {
        case "image/png";
        case "image/jpg";
        case "image/jpeg";
        case "image/tiff";
        case "image/gif";
            if (is_uploaded_file($type["tmp_name"])) {
                $name = "img" . $type["name"] . time();
                $ext = pathinfo($type["name"], PATHINFO_EXTENSION);
                $fullname = $name . "." . $ext;
                $fileupload = move_uploaded_file($type["tmp_name"], "img/$fullname");
                if ($fileupload) {
                    return "img/" . $fullname;
                }
            }

            break;
        default:
            return null;
    }
};

function both($type)
{
    switch ($type["type"]) {
        case "image/png";
        case "image/jpg";
        case "image/jpeg";
        case "image/tiff";
        case "image/gif";
        case "application/pdf";
        case "application/vnd.openxmlformats-officedocument.wordprocessingml.document";
            if (is_uploaded_file($type["tmp_name"])) {
                $name = "meb" . $type["name"] . time();
                $ext = pathinfo($type["name"], PATHINFO_EXTENSION);
                $fullname = $name . "." . $ext;
                $fileupload = move_uploaded_file($type["tmp_name"], "med/$fullname");
                if ($fileupload) {
                    return "med/" . $fullname;
                }
            }

            break;
        default:
        return null;
    }
}
