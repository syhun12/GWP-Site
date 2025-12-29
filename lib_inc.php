<?php

ob_start('ob_gzhandler');
header("Content-Type: text/html; charset=utf-8");
header("Access-Control-Allow-Origin: *");

ini_set('session.cache_expire', 86400);
ini_set('session.gc_maxlifetime', 86400);
ini_set('session.use_trans_sid', 0);
ini_set('url_rewriter.tags', '');
ini_set("session.gc_probability", 1);
ini_set("session.gc_divisor", 100);

session_save_path($_SERVER['DOCUMENT_ROOT'].'/sessions');
session_cache_limiter('nocache, must_revalidate');
session_set_cookie_params(0, "/");
session_start();

header('P3P: CP="ALL CURa ADMa DEVa TAIa OUR BUS IND PHY ONL UNI PUR FIN COM NAV INT DEM CNT STA POL HEA PRE LOC OTC"');

include $_SERVER['DOCUMENT_ROOT']."/db_inc.php";
include $_SERVER['DOCUMENT_ROOT']."/config_inc.php";
include $_SERVER['DOCUMENT_ROOT']."/config_arr_inc.php";
include $_SERVER['DOCUMENT_ROOT']."/Mobile_Detect.php";
include $_SERVER['DOCUMENT_ROOT']."/lib.mail.php";
//include $_SERVER['DOCUMENT_ROOT']."/htmlpurify_inc.php";

$detect_mobile = new Mobile_Detect();
if ($detect_mobile->isMobile()) {
    $chk_mobile = true;
} else {
    $chk_mobile = false;
}

ini_set('display_errors', '0');
// 캐시를 사용할 경우
// opcache_reset();


/*if ($_SERVER['REMOTE_ADDR']=='220.77.25.19') {
    $chk_admin = true;
} else {
    if ($_SESSION['_mt_level']=='9') {
        $chk_admin = true;
    } else {
        $chk_admin = false;
    }
}*/



function jm_alert($msg, $url="", $ttl="")
{
    if ($msg != "") {
        if($url){
            echo "<script type=\"text/javascript\">
                    alert('".$msg."');
                    location.href = '".$url."';
                </script>";
        }else{
            echo "<script type=\"text/javascript\">
                    alert('".$msg."');
                </script>";
        }
    } else {
        echo "<script type=\"text/javascript\">
                    ".$url.";
                </script>";
    }
    exit;
}

function alert($msg, $url="", $ttl="")
{
    if ($msg != "") {
        if($url){
            echo "<script type=\"text/javascript\">
                    alert('".$msg."');
                    location.href = '".$url."';
                </script>";
        }else{
            echo "<script type=\"text/javascript\">
                    alert('".$msg."');
                    history.go(-1);
                </script>";
        }
    } else {
        echo "<script type=\"text/javascript\">
                    ".$url.";
                </script>";
    }
    exit;
}

function gotourl($url)
{
    $url = "document.location.href = '".$url."'";
    echo "<script type=\"text/javascript\">
            ".$url.";
        </script>";
    exit;
}

function parent_gotourl($url)
{
    $url = "parent.document.location.href = '".$url."'";
    echo "<script type=\"text/javascript\">
            ".$url.";
        </script>";
    exit;
}

function opener_gotourl($url)
{
    $url = "opener.document.location.href = '".$url."'";
    echo "<script type=\"text/javascript\">
            ".$url.";
        </script>";
    exit;
}

function page_listing_xhr($cur_page, $total_page, $f_name)
{
    $retValue = '<nav aria-label="Page navigation example"><ul class="pagination mt-3">';
    if ($cur_page > 1) {
        $retValue .= '<li class="page-item" onclick="'.$f_name.'(\''.($cur_page-1).'\')"> <a class="page-link" href="javascript:;" tabindex="-1"><i class="bi bi-chevron-left"></i></a></li>';
    } else {
        $retValue .= '<li class="page-item"><a class="page-link" href="javascript:;"><i class="bi bi-chevron-left"></i></a></li>';
    }
    $start_page = (((int)(($cur_page - 1) / 5)) * 5) + 1;
    $end_page = $start_page + 5;
    if ($end_page >= $total_page) {
        $end_page = $total_page;
    }
    if ($total_page > 1) {
        for ($k=$start_page;$k<=$end_page;$k++) {
            if ($cur_page != $k) {
                $retValue .= '<li class="page-item" onclick="'.$f_name.'(\''.$k.'\')"><a class="page-link" href="javascript:;">'.$k.'</a></li>';
            } else {
                $retValue .= '<li class="page-item active" onclick="'.$f_name.'(\''.$k.'\')"> <a class="page-link" href="javascript:;">'.$k.' <span class="sr-only">(current)</span></a></li>';
            }
        }
    }

    if ($cur_page < $total_page && $total_page > 1) {
        $retValue .= '<li class="page-item" onclick="'.$f_name.'(\''.($cur_page+1).'\')"> <a class="page-link" href="javascript:;"><i class="bi bi-chevron-right"></i></a></li>';
    } else {
        $retValue .= '<li class="page-item "> <a class="page-link" href="javascript:;"><i class="bi bi-chevron-right"></i></a></li>';
    }
    $retValue .= '</ul></nav>';

    if ($total_page>1) {
        $retValue .= '<script type="text/javascript"><!-- if(windowWidth<576) { $(\'.m_more\').show(); } //--></script>';
    }

    return $retValue;
}

function page_listing($cur_page, $total_page, $url, $link_id="")
{
    $retValue = "<nav class=\"m-3\" aria-label=\"Page navigation\"><ul class=\"page-light pagination justify-content-center\">";
    if ($cur_page > 1) {
        $retValue .= "<li class=\"page-item\"><a class=\"page-link\" aria-label=\"이전\" href=\"".$url.($cur_page-1).$link_id."\"><span aria-hidden=\"true\">&laquo;</span></a></li>";
    } else {
        $retValue .= "<li class=\"page-item disabled\"><a class=\"page-link\" href=\"#\" tabindex=\"-1\" aria-disabled=\"true\"><span aria-hidden=\"true\">&laquo;</span></a></li>";
    }
    $start_page = (((int)(($cur_page - 1) / 5)) * 5) + 1;
    $end_page = $start_page + 5;
    if ($end_page >= $total_page) {
        $end_page = $total_page;
    }
    if ($total_page > 1) {
        for ($k=$start_page;$k<=$end_page;$k++) {
            if ($cur_page != $k) {
                $retValue .= "<li class=\"page-item\"><a class=\"page-link\" href=\"".$url.$k.$link_id."\">".$k."</a></li>";
            } else {
                $retValue .= "<li class=\"page-item active\" aria-current=\"page\"><a class=\"page-link\" href=\"".$url.$k.$link_id."\">".$k."</a></li>";
            }
        }
    }

    if ($cur_page < $total_page && $total_page > 1) {
        $retValue .= "<li class=\"page-item\"><a class=\"page-link\" aria-label=\"다음\" href=\"".$url.($cur_page+1).$link_id."\"><span aria-hidden=\"true\">&raquo;</span></a></li>";
    } else {
        $retValue .= "<li class=\"page-item disabled\"><a class=\"page-link\" href=\"#\" tabindex=\"-1\" aria-disabled=\"true\"><span aria-hidden=\"true\">&raquo;</span></a></li>";
    }
    $retValue .= "</ul></nav>";

    return $retValue;
}

function page_listing_user($cur_page, $total_page, $url, $link_id="")
{
    $retValue = '<ul class="pagination">';
    if ($cur_page > 1) {
        $retValue .= '<li class="mr-4"><a href="'.$url.($cur_page-1).$link_id.'" class=""><i class="ri-arrow-left-s-line"></i></a></li>';
    } else {
        $retValue .= '<li class="mr-4"><a class="disabled"><i class="ri-arrow-left-s-line"></i></a></li>';
    }
    $start_page = (((int)(($cur_page - 1) / 5)) * 5) + 1;
    $end_page = $start_page + 5;
    if ($end_page >= $total_page) {
        $end_page = $total_page;
    }
    if ($total_page > 1) {
        for ($k=$start_page;$k<=$end_page;$k++) {
            if ($cur_page != $k) {
                $retValue .= '<li class="mb-n1"><a href="'.$url.$k.$link_id.'" class="">'.$k.'</a></li>';
            } else {
                $retValue .= '<li class="mb-n1"><a href="'.$url.$k.$link_id.'" class="on">'.$k.'</a></li>';
            }
        }
    }

    if ($cur_page < $total_page && $total_page > 1) {
        $retValue .= '<li class="ml-4"><a href="'.$url.($cur_page+1).$link_id.'"><i class="ri-arrow-right-s-line"></i></a></li>';
    } else {
        $retValue .= '<li class="ml-4"><a class="disabled"><i class="ri-arrow-right-s-line"></i></a></li>';
    }
    $retValue .= '</ul>';

    return $retValue;
}

function page_listing_fr($cur_page, $total_page, $url, $link_id="")
{
    $retValue = '<div class="w-100"><ul class="pagination">';
    if ($cur_page > 1) {
        $retValue .= '<li class="mr-2"><a href="'.$url.($cur_page-1).$link_id.'"><i class="xi-angle-left"></i></a></li>';
    } else {
        $retValue .= '<li class="mr-2"><a href="#" class="disabled"><i class="xi-angle-left"></i></a></li>';
    }
    $start_page = (((int)(($cur_page - 1) / 5)) * 5) + 1;
    $end_page = $start_page + 5;
    if ($end_page >= $total_page) {
        $end_page = $total_page;
    }
    if ($total_page > 1) {
        for ($k=$start_page;$k<=$end_page;$k++) {
            if ($cur_page != $k) {
                $retValue .= '<li class="mb-n1"><a href="'.$url.$k.$link_id.'">'.$k.'</a></li>';
            } else {
                $retValue .= '<li class="mb-n1"><a href="'.$url.$k.$link_id.'" class="on">'.$k.'</a></li>';
            }
        }
    }

    if ($cur_page < $total_page && $total_page > 1) {
        $retValue .= '<li class="ml-2"><a href="'.$url.($cur_page+1).$link_id.'"><i class="xi-angle-right"></i></a></li>';
    } else {
        $retValue .= '<li class="ml-2"><a href="#" class="disabled"><i class="xi-angle-right"></i></a></li>';
    }
    $retValue .= "</ul></nav>";

    return $retValue;
}

function check_file_ext($filename, $allow_ext)
{
    if ($filename == "") {
        return true;
    }
    $ext = get_file_ext($filename);
    $allow_ext = explode(";", $allow_ext);
    $sw_allow_ext = false;
    for ($i=0; $i<count($allow_ext); $i++) {
        if ($ext == $allow_ext[$i]) {
            $sw_allow_ext = true;
            break;
        }
    }

    return $sw_allow_ext;
}

function upload_file($srcfile, $destfile, $dir)
{
    if ($destfile == "") {
        return false;
    }
    move_uploaded_file($srcfile, $dir.$destfile);
    chmod($dir.$destfile, 0666);

    return true;
}

function get_file_ext($filename)
{
    if ($filename == "") {
        return "";
    }
    $type = explode(".", $filename);
    $ext = strtolower($type[count($type)-1]);

    return $ext;
}

function cut_str($strSource, $iStart, $iLength, $tail="")
{
    $iSourceLength = mb_strlen($strSource, "UTF-8");

    if ($iSourceLength > $iLength) {
        return mb_substr($strSource, $iStart, $iLength, "UTF-8").$tail;
    } else {
        return $strSource;
    }
}

function thumnail($file, $save_filename, $save_path, $max_width, $max_height)
{
    $img_info = getimagesize($file);
    if ($img_info[2] == 1) {
        $src_img = ImageCreateFromGif($file);
    } elseif ($img_info[2] == 2) {
        $src_img = ImageCreateFromJPEG($file);
    } elseif ($img_info[2] == 3) {
        $src_img = ImageCreateFromPNG($file);
    } else {
        return 0;
    }
    $img_width = $img_info[0];
    $img_height = $img_info[1];

    if ($img_width > $max_width || $img_height > $max_height) {
        if ($img_width == $img_height) {
            $dst_width = $max_width;
            $dst_height = $max_height;
        } elseif ($img_width > $img_height) {
            $dst_width = $max_width;
            $dst_height = ceil(($max_width / $img_width) * $img_height);
        } else {
            $dst_height = $max_height;
            $dst_width = ceil(($max_height / $img_height) * $img_width);
        }
    } else {
        $dst_width = $img_width;
        $dst_height = $img_height;
    }
    if ($dst_width < $max_width) {
        $srcx = ceil(($max_width - $dst_width)/2);
    } else {
        $srcx = 0;
    }
    if ($dst_height < $max_height) {
        $srcy = ceil(($max_height - $dst_height)/2);
    } else {
        $srcy = 0;
    }

    if ($img_info[2] == 1) {
        $dst_img = imagecreate($max_width, $max_height);
    } else {
        $dst_img = imagecreatetruecolor($max_width, $max_height);
    }

    $bgc = ImageColorAllocate($dst_img, 255, 255, 255);
    ImageFilledRectangle($dst_img, 0, 0, $max_width, $max_height, $bgc);
    ImageCopyResampled($dst_img, $src_img, $srcx, $srcy, 0, 0, $dst_width, $dst_height, ImageSX($src_img), ImageSY($src_img));

    if ($img_info[2] == 1) {
        ImageInterlace($dst_img);
        ImageGif($dst_img, $save_path.$save_filename);
    } elseif ($img_info[2] == 2) {
        ImageInterlace($dst_img);
        ImageJPEG($dst_img, $save_path.$save_filename);
    } elseif ($img_info[2] == 3) {
        ImagePNG($dst_img, $save_path.$save_filename);
    }
    @ImageDestroy($dst_img);
    @ImageDestroy($src_img);
}

function thumnail_width($file, $save_filename, $save_path, $max_width)
{
    $img_info = getimagesize($file);
    if ($img_info[2] == 1) {
        $src_img = ImageCreateFromGif($file);
    } elseif ($img_info[2] == 2) {
        $src_img = ImageCreateFromJPEG($file);
    } elseif ($img_info[2] == 3) {
        $src_img = ImageCreateFromPNG($file);
    } else {
        return 0;
    }

    $img_width = $img_info[0];
    $img_height = $img_info[1];

    $dst_width = $max_width;
    $dst_height = round($dst_width*($img_height/$img_width));

    $srcx = 0;
    $srcy = 0;

    if ($img_info[2] == 1) {
        $dst_img = imagecreate($dst_width, $dst_height);
    } else {
        $dst_img = imagecreatetruecolor($dst_width, $dst_height);
    }

    ImageCopyResampled($dst_img, $src_img, $srcx, $srcy, 0, 0, $dst_width, $dst_height, ImageSX($src_img), ImageSY($src_img));

    if ($img_info[2] == 1) {
        ImageInterlace($dst_img);
        ImageGif($dst_img, $save_path.$save_filename);
    } elseif ($img_info[2] == 2) {
        ImageInterlace($dst_img);
        ImageJPEG($dst_img, $save_path.$save_filename);
    } elseif ($img_info[2] == 3) {
        ImagePNG($dst_img, $save_path.$save_filename);
    }
    @ImageDestroy($dst_img);
    @ImageDestroy($src_img);
}

function thumbnail_crop_center($file, $save_filename, $save_path, $max_width, $max_height)
{
    //사이즈에 맞춰 채워 넣는 방식으로 수정, 아래 scale_image_fill 함수 참고 2015-04-21 이창민
    $img_info = getimagesize($file);

    if ($img_info[2] == 1) {
        $src = ImageCreateFromGif($file);
    } elseif ($img_info[2] == 2) {
        $src = ImageCreateFromJPEG($file);
    } elseif ($img_info[2] == 3) {
        $src = ImageCreateFromPNG($file);
    } else {
        return 0;
    }

    $dst = imagecreatetruecolor($max_width, $max_height);
    imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));

    $src_width = imagesx($src);
    $src_height = imagesy($src);

    $dst_width = imagesx($dst);
    $dst_height = imagesy($dst);

    $new_width = $dst_width;
    $new_height = round($new_width*($src_height/$src_width));
    $new_x = 0;
    $new_y = round(($dst_height-$new_height)/2);

    $next = $new_height < $dst_height;

    if ($next) {
        $new_height = $dst_height;
        $new_width = round($new_height*($src_width/$src_height));
        $new_x = round(($dst_width - $new_width)/2);
        $new_y = 0;
    }

    imagecopyresampled($dst, $src, $new_x, $new_y, 0, 0, $new_width, $new_height, $src_width, $src_height);

    if ($img_info[2] == 1) {
        ImageInterlace($dst);
        ImageGif($dst, $save_path.$save_filename);
    } elseif ($img_info[2] == 2) {
        ImageInterlace($dst);
        ImageJPEG($dst, $save_path.$save_filename);
    } elseif ($img_info[2] == 3) {
        ImagePNG($dst, $save_path.$save_filename);
    }

    @ImageDestroy($dst_img);
    @ImageDestroy($src_img);
}

function scale_image_fill($src_image, $save_filename, $save_path, $max_width, $max_height)
{
    $img_info = getimagesize($src_image);

    if ($img_info[2] == 1) {
        $src = ImageCreateFromGif($src_image);
    } elseif ($img_info[2] == 2) {
        $src = ImageCreateFromJPEG($src_image);
    } elseif ($img_info[2] == 3) {
        $src = ImageCreateFromPNG($src_image);
    } else {
        return 0;
    }

    $dst = imagecreatetruecolor($max_width, $max_height);
    imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));

    $src_width = imagesx($src);
    $src_height = imagesy($src);

    $dst_width = imagesx($dst);
    $dst_height = imagesy($dst);

    $new_width = $dst_width;
    $new_height = round($new_width*($src_height/$src_width));
    $new_x = 0;
    $new_y = round(($dst_height-$new_height)/2);

    $next = $new_height < $dst_height;

    if ($next) {
        $new_height = $dst_height;
        $new_width = round($new_height*($src_width/$src_height));
        $new_x = round(($dst_width - $new_width)/2);
        $new_y = 0;
    }

    imagecopyresampled($dst, $src, $new_x, $new_y, 0, 0, $new_width, $new_height, $src_width, $src_height);

    if ($img_info[2] == 1) {
        ImageInterlace($dst);
        ImageGif($dst, $save_path.$save_filename);
    } elseif ($img_info[2] == 2) {
        ImageInterlace($dst);
        ImageJPEG($dst, $save_path.$save_filename);
    } elseif ($img_info[2] == 3) {
        ImagePNG($dst, $save_path.$save_filename);
    }

    @ImageDestroy($dst_img);
    @ImageDestroy($src_img);
}

function scale_image_fit($src_image, $save_filename, $save_path, $max_width, $max_height)
{
    $img_info = getimagesize($src_image);

    if ($img_info[2] == 1) {
        $src = ImageCreateFromGif($src_image);
    } elseif ($img_info[2] == 2) {
        $src = ImageCreateFromJPEG($src_image);
    } elseif ($img_info[2] == 3) {
        $src = ImageCreateFromPNG($src_image);
    } else {
        return 0;
    }

    $dst = imagecreatetruecolor($max_width, $max_height);
    imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));

    $src_width = imagesx($src);
    $src_height = imagesy($src);

    $dst_width = imagesx($dst);
    $dst_height = imagesy($dst);

    $new_width = $dst_width;
    $new_height = round($new_width*($src_height/$src_width));
    $new_x = 0;
    $new_y = round(($dst_height-$new_height)/2);

    $next = $new_height > $dst_height;

    if ($next) {
        $new_height = $dst_height;
        $new_width = round($new_height*($src_width/$src_height));
        $new_x = round(($dst_width - $new_width)/2);
        $new_y = 0;
    }

    imagecopyresampled($dst, $src, $new_x, $new_y, 0, 0, $new_width, $new_height, $src_width, $src_height);

    if ($img_info[2] == 1) {
        ImageInterlace($dst);
        ImageGif($dst, $save_path.$save_filename);
    } elseif ($img_info[2] == 2) {
        ImageInterlace($dst);
        ImageJPEG($dst, $save_path.$save_filename);
    } elseif ($img_info[2] == 3) {
        ImagePNG($dst, $save_path.$save_filename);
    }

    @ImageDestroy($dst_img);
    @ImageDestroy($src_img);
}

function get_text($str)
{
    $source[] = "/</";
    $target[] = "&lt;";
    $source[] = "/>/";
    $target[] = "&gt;";
    $source[] = "/\'/";
    $target[] = "&#039;";

    return preg_replace($source, $target, strip_tags($str));
}

function make_mktime($date)
{
    $date_ex = explode(" ", $date);
    $date_ex2 = explode("-", $date_ex[0]);
    $date_ex3 = explode(":", $date_ex[1]);

    $s_time = mktime($date_ex3[0], $date_ex3[1], $date_ex3[2], $date_ex2[1], $date_ex2[2], $date_ex2[0]);

    return $s_time;
}

function printr($arr_val)
{
    echo "<pre>";
    print_r($arr_val);
    echo "</pre>";
}

function fnc_Day_Name($strDate)
{
    $strDate = substr($strDate, 0, 10);
    $days = array("일","월","화","수","목","금","토");
    $temp_day = date("w", strtotime($strDate));
    return $days[$temp_day];
}

function TimeType($time_t)
{
    $hour = date("H", strtotime($time_t));
    $min  = date("i", strtotime($time_t));

    if ($hour > 12) {
        $hour = $hour - 12;
        $result = "오후 " . $hour. ":". $min;
    } else {
        $result = "오전 " . $hour. ":". $min;
    }

    return $result;
}

function DateType($strDate, $type="1")
{
    if ($strDate=="" || $strDate=="0000-00-00 00:00:00") {
        $strDate = "-";
    } else {
        if ($type=="1") {
            $strDate = str_replace("-", ".", substr($strDate, 0, 10));
        } elseif ($type=="2") {
            $strDate = str_replace("-", ".", substr($strDate, 0, 16));
        } elseif ($type=="3") {
            $strDate = str_replace("-", ".", substr($strDate, 0, 10))."&nbsp;(".fnc_Day_Name($strDate).")";
        } elseif ($type=="4") {
            $strDate = str_replace("-", ".", substr($strDate, 0, 10))."&nbsp;(".fnc_Day_Name($strDate).")&nbsp;".substr($strDate, 11, 5);
        } elseif ($type=="5") {
            $strDate = str_replace("-", ".", substr($strDate, 2, 8));
        } elseif ($type=="6") {
            $strDate = str_replace("-", ".", substr($strDate, 2, 8))."&nbsp;(".fnc_Day_Name($strDate).")&nbsp;".substr($strDate, 11, 5);
        } elseif ($type=="7") {
            $strDate = substr($strDate, 11, 5);
        } elseif ($type=="8") {
            $strDate = str_replace("-", ".", substr($strDate, 2, 8))."&nbsp;".substr($strDate, 11, 5);
        } elseif ($type=="9") {
            $strDate = str_replace("-", ".", substr($strDate, 2, 8))."&nbsp;(".fnc_Day_Name($strDate).")<br/>".substr($strDate, 11, 5);
        } elseif ($type=="10") {
            $strDate = str_replace("-", "년 ", substr($strDate, 2, 5))."월";
        } elseif ($type=="11") {
            $strDate_ex1 = explode(' ', $strDate);
            $strDate_ex2 = explode('-', $strDate_ex1[0]);

            $strDate = $strDate_ex2[0]."년 ".$strDate_ex2[1]."월 ".$strDate_ex2[2]."일&nbsp;(".fnc_Day_Name($strDate).")";
        } elseif ($type=="12") {
            $strDate = str_replace("-", ".", substr($strDate, 2, 8))."&nbsp;(".fnc_Day_Name($strDate).")";
        } elseif ($type=="13") {
            $strDate_ex1 = explode(' ', $strDate);
            $strDate_ex2 = explode('-', $strDate_ex1[0]);

            $strDate = $strDate_ex2[1]."월 ".$strDate_ex2[2]."일"."&nbsp;".fnc_Day_Name($strDate)."요일<br>".TimeType($strDate_ex1[1]);
        } elseif ($type=="14") {
            $strDate_ex1 = explode(' ', $strDate);
            $strDate_ex2 = explode('-', $strDate_ex1[0]);

            $strDate = $strDate_ex2[1]."월 ".$strDate_ex2[2]."일"."&nbsp;(".fnc_Day_Name($strDate).")";
        } elseif ($type=="15") {
            $strDate_ex1 = explode(' ', $strDate);

            $strDate = TimeType($strDate_ex1[1]);
        } elseif ($type=="16") {
            $strDate_ex1 = explode(' ', $strDate);
            $strDate_ex2 = explode('-', $strDate_ex1[0]);

            $strDate = $strDate_ex2[1]."월 ".$strDate_ex2[2]."일"."&nbsp;".fnc_Day_Name($strDate)."요일 ".TimeType($strDate_ex1[1]);
        } elseif ($type=="17") {
            $strDate_ex1 = explode(' ', $strDate);
            $strDate_ex2 = explode('-', $strDate_ex1[0]);

            $strDate = fnc_Day_Name($strDate)."요일 ".TimeType($strDate_ex1[1]);
        }
    }

    return $strDate;
}

function format_phone($phone)
{
    $phone = preg_replace("/[^0-9]/", "", $phone);
    $length = strlen($phone);

    switch($length) {
        case 11:
            return preg_replace("/([0-9]{3})([0-9]{4})([0-9]{4})/", "$1-$2-$3", $phone);
            break;
        case 10:
            return preg_replace("/([0-9]{3})([0-9]{3})([0-9]{4})/", "$1-$2-$3", $phone);
            break;
        case 9:
            return preg_replace("/([0-9]{2})([0-9]{3})([0-9]{4})/", "$1-$2-$3", $phone);
            break;
        default:
            return $phone;
            break;
    }
}

function get_srt_code()
{
    global $DB, $db_cart_t;

    $unique = false;
    do {
        $uid = substr("M".date("ymdHis", time()).strtoupper(md5(mt_rand())), 0, 16);
        $query = "select * from space_rental_t where srt_code = '".$uid."'";
        $cnt = $DB->count_query($query);
        if ($cnt < 1) {
            $unique = true;
            break;
        }
    } while ($unique == false);

    return $uid;
}

//htmlpurify
function xss_clean($data)
{
    global $purifier;

    $rtn = $purifier->purify($data);

    return $rtn;
}

function xss_clean_arr($data)
{
    global $purifier;

    $rtn = array();
    foreach ($data as $key => $val) {
        $rtn[$key] = $purifier->purify($val);
    }

    return $rtn;
}

function get_file_url($file_nm)
{
    global $ct_no_img_url, $ct_img_url, $ct_img_dir;

    if ($file_nm=="http") {
        $rtn = strip_tags($file_nm);
    } else {
        if (is_file($ct_img_dir."/".$file_nm)) {
            $rtn = $ct_img_url."/".$file_nm;
        } else {
            $rtn = $ct_no_img_url;
        }
    }

    return $rtn;
}

function pt_tag_chg($pt_tag)
{
    $rtn = '';
    if ($pt_tag) {
        $pt_tag_ex = explode(',', $pt_tag);

        if ($pt_tag_ex) {
            foreach ($pt_tag_ex as $key => $val) {
                if ($val) {
                    $rtn .= "<span class='inx-chip mr-2 mb-1'>#".$val."</span>";
                }
            }
        }
    }

    return $rtn;
}

function get_setup_t_info()
{
    global $DB;

    $query = "select * from setup_t where st_idx = '1'";
    $row = $DB->fetch_query($query);

    return $row;
}

function mt_sms_make()
{
    return mt_rand(111111, 999999);
}

//sql_injection
function sqli_filter($string)
{
    $filtered_string = strtolower($string);
    $filtered_string = str_replace("--", "", $filtered_string);
    $filtered_string = str_replace(";", "", $filtered_string);
    $filtered_string = str_replace("/*", "", $filtered_string);
    $filtered_string = str_replace("*/", "", $filtered_string);
    $filtered_string = str_replace("//", "", $filtered_string);
    //$filtered_string = str_replace(" ","",$filtered_string);
    //$filtered_string = str_replace("#","",$filtered_string);
    //$filtered_string = str_replace("||","",$filtered_string);
    $filtered_string = str_replace("admin'", "", $filtered_string);
    $filtered_string = str_replace("union", "", $filtered_string);
    $filtered_string = str_replace("collate", "", $filtered_string);
    $filtered_string = str_replace("drop", "", $filtered_string);
    $filtered_string = str_replace("select", "", $filtered_string);
    $filtered_string = str_replace("convert", "", $filtered_string);
    $filtered_string = str_replace("char", "", $filtered_string);
    $filtered_string = str_replace("exec", "", $filtered_string);
    $filtered_string = str_replace("sysdate", "", $filtered_string);
    $filtered_string = str_replace("sleep", "", $filtered_string);
    $filtered_string = str_replace("now()", "", $filtered_string);
    $filtered_string = str_replace("SelSelectect", "", $filtered_string);
    $filtered_string = str_replace("tect", "", $filtered_string);
    $filtered_string = str_replace("xor(", "", $filtered_string);
    $filtered_string = str_replace("if(", "", $filtered_string);
    $filtered_string = str_replace("union", "", $filtered_string);
    $filtered_string = str_replace("sysdate", "", $filtered_string);
    $filtered_string = str_replace("concat", "", $filtered_string);

    return $filtered_string;
}

function sqli_filter2($string)
{
    global $chk_admin2;
    $filtered_string = strtolower($string);

    $arr_string = array(
        'union',
        'collate',
        'drop',
        'select',
        'convert',
        'char',
        'exec',
        'sysdate',
        'sleep',
        'xor',
        'if(',
        'union',
        'concat',
        'elt',
        'information_schema',
        'plugins',
    );

    $chk_t = 0;
    foreach ($arr_string as $key => $val) {
        if (preg_match("/".$filtered_string."/", $val)) {
            $chk_t++;
        }
    }

    if ($chk_t>0) {
        $filtered_string = '';
    } else {
        $filtered_string = $string;
    }

    return $filtered_string;
}

if (!$chk_admin) {
    if ($_GET) {
        parse_str($_SERVER['QUERY_STRING'], $arr_get_query);

        if ($arr_get_query) {
            foreach ($arr_get_query as $key => $val) {
                if ($val) {
                    $_GET[$key] = sqli_filter2($val);
                }
            }
        }
    }

    if ($_POST) {
        if ($_POST['act']=='research') {
            $chk_post_val = 'N';
        } else {
            $chk_post_val = 'Y';
        }
        if ($chk_post_val=='Y') {
            parse_str($_POST, $arr_post_query);

            if ($arr_post_query) {
                foreach ($arr_post_query as $key => $val) {
                    if ($val) {
                        $_POST[$key] = sqli_filter2($val);
                    }
                }
            } else {
                unset($arr_post_query);
                $arr_post_query = $_POST;

                foreach ($arr_post_query as $key => $val) {
                    if ($val) {
                        $_POST[$key] = sqli_filter2($val);
                    }
                }
            }
        }
    }
}



function sch_member($mt_id){
    global $DB;
    $sqlz = "select * from member_t where mt_id = '{$mt_id}' ";
    $row = $DB->fetch_assoc($sqlz);
    return $row;
}

function sch_inquiry_reply($idx){
    global $DB;
    $sqlz = "select * from app_t where wr_is_reply = '1' and parent_idx = '{$idx}' ";
    $row = $DB->fetch_assoc($sqlz);
    return $row;
}

function set_encrypt($str)
{
    $secret_key = "123456789";
    $secret_iv = "#@$%^&*()_+=-";
    $key = hash('sha256', $secret_key);
    $iv = substr(hash('sha256', $secret_iv), 0, 32)    ;
    return str_replace("=", "", base64_encode(
            openssl_encrypt($str, "AES-256-CBC", $key, 0, $iv))
    );
}

function set_decrypt($str)
{
    $secret_key = "123456789";
    $secret_iv = "#@$%^&*()_+=-";
    $key = hash('sha256', $secret_key);
    $iv = substr(hash('sha256', $secret_iv), 0, 32);
    return openssl_decrypt(
        base64_decode($str), "AES-256-CBC", $key, 0, $iv
    );
}


if ($_GET) {
    if ($chk_admin) {
        $chk_post_val = 'N';
    } else {
        $chk_post_val = 'Y';
    }

    if ($chk_post_val=='Y') {
        parse_str($_SERVER['QUERY_STRING'], $arr_get_query);

        if ($arr_get_query) {
            foreach ($arr_get_query as $key => $val) {
                if ($val) {
                    $_GET[$key] = sqli_filter2($val);
                }
            }
        }
    }
}

if ($_POST) {
    if ($_POST['act']=='research' || $_POST['act']=='login' || $_POST['act']=='join_step2' || $_POST['act']=='welcome_research' || $_POST['act']=='welcome_research_agree') {
        $chk_post_val = 'N';
    } else {
        if ($chk_admin) {
            $chk_post_val = 'N';
        } else {
            $chk_post_val = 'Y';
        }
    }
    if ($chk_post_val=='Y') {
        parse_str($_POST, $arr_post_query);

        if ($arr_post_query) {
            foreach ($arr_post_query as $key => $val) {
                if ($val) {
                    $_POST[$key] = sqli_filter2($val);
                }
            }
        } else {
            unset($arr_post_query);
            $arr_post_query = $_POST;

            foreach ($arr_post_query as $key => $val) {
                if ($val) {
                    $_POST[$key] = sqli_filter2($val);
                }
            }
        }
    }
}

function send_mail_quote_mng($mail_subject,$mail_con){
    mailer("info@gwpacific.com",$mail_subject,$mail_con);
}
function send_mail_quote_member($to,$mail_subject,$mail_con){
    mailer($to,$mail_subject,$mail_con);
}

function add_visitdata($lang)
{
    // 방문자 데이터 추가

    global $DB;

    $currdate = date('Y-m-d');

    $mobile_agent = "/(iPod|iPhone|Android|BlackBerry|SymbianOS|SCH-M\d+|Opera Mini|Windows CE|Nokia|SonyEricsson|webOS|PalmOS)/";

    if(preg_match($mobile_agent, $_SERVER['HTTP_USER_AGENT'])){
        $device_visit = "Mobile";
    }else{
        $device_visit = "PC";
    }

    $sql1 = "select * from visit_t where ip_addr = '{$_SERVER["REMOTE_ADDR"]}' and v_date like '{$currdate}%' limit 1 ";
    $row1 = $DB->fetch_assoc($sql1);
    if($row1['idx']){
        $sql2 = "update visit_t set lang = '{$lang}', ip_addr = '{$_SERVER["REMOTE_ADDR"]}', v_device = '{$device_visit}', v_date = NOW() where idx = '{$row1['idx']}' ";
        $DB->db_query($sql2);
    }else{
        $sql2 = "insert into visit_t set lang = '{$lang}', ip_addr = '{$_SERVER["REMOTE_ADDR"]}', v_device = '{$device_visit}', v_date = NOW() ";
        $DB->db_query($sql2);
    }
}

function del_spam_contact()
{
    // 일반 문의 스팸 삭제

    global $DB;

    // 성의 길이가 20보다 긴 경우 삭제
    $sql = "DELETE FROM contact_t where LENGTH(c_name1)>20 ";
    $DB->db_query($sql);
}
del_spam_contact();