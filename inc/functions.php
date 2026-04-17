<?php
function resize_crop_image($max_width, $max_height, $source_file, $dst_dir, $quality = 80)
{
    $imgsize = getimagesize($source_file);
    $width = $imgsize[0];
    $height = $imgsize[1];
    $mime = $imgsize['mime'];

    switch ($mime) {
        case 'image/gif':
            $image_create = "imagecreatefromgif";
            $image_save = "imagegif";
            $new_image_ext = 'gif';
            break;

        case 'image/png':
            $image_create = "imagecreatefrompng";
            $image_save = "imagepng";
            $new_image_ext = 'png';
            $quality = 7; // من 0 إلى 9 في PNG
            break;

        case 'image/jpeg':
        case 'image/jpg':
            $image_create = "imagecreatefromjpeg";
            $image_save = "imagejpeg";
            $new_image_ext = 'jpg';
            break;

        default:
            return false;
    }

    $src_img = $image_create($source_file);

    $src_aspect = $width / $height;
    $dst_aspect = $max_width / $max_height;

    if ($src_aspect >= $dst_aspect) {
        // اقتصاص أفقي
        $new_height = $max_height;
        $new_width = $width / ($height / $max_height);
    } else {
        // اقتصاص عمودي
        $new_width = $max_width;
        $new_height = $height / ($width / $max_width);
    }

    $x_mid = $new_width / 2;  // منتصف الصورة الجديدة
    $y_mid = $new_height / 2;

    $new_image = imagecreatetruecolor($max_width, $max_height);
    imagecopyresampled($new_image, $src_img, 0, 0, ($x_mid - $max_width / 2), ($y_mid - $max_height / 2), $new_width, $new_height, $width, $height);

    $image_save($new_image, $dst_dir, $quality);

    return true;
}

?>
