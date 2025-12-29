<?php

$arr_pt_type = array(
    1 => '모두팝',
    2 => '모두콘',
    3 => '모두해유',
    4 => 'LAB',
    5 => '커리어랩',
);

$arr_pt_type_option = '';
foreach ($arr_pt_type as $key => $val) {
    if ($val) {
        $arr_pt_type_option .= "<option value='".$key."' >".$val."</option>";
    }
}

$arr_pt_status = array(
    1 => '모집중',
    2 => '모집마감',
);

$arr_pt_status_option = '';
foreach ($arr_pt_status as $key => $val) {
    if ($val) {
        $arr_pt_status_option .= "<option value='".$key."' >".$val."</option>";
    }
}

$arr_srt_space = array(
    1 => '강남캠퍼스',
    2 => '대전캠퍼스',
);

$arr_srt_space_option = '';
foreach ($arr_srt_space as $key => $val) {
    if ($val) {
        $arr_srt_space_option .= "<option value='".$key."' >".$val."</option>";
    }
}

$arr_srt_company = array(
    1 => '개인',
    2 => '기업',
);

$arr_srt_company_option = '';
foreach ($arr_srt_company as $key => $val) {
    if ($val) {
        $arr_srt_company_option .= "<option value='".$key."' >".$val."</option>";
    }
}

$arr_srt_food = array(
    1 => '취식예정',
    2 => '해당사항없음',
);

$arr_srt_food_option = '';
foreach ($arr_srt_food as $key => $val) {
    if ($val) {
        $arr_srt_food_option .= "<option value='".$key."' >".$val."</option>";
    }
}

$arr_srt_status = array(
    1 => '승인대기',
    2 => '승인완료',
    3 => '승인거절',
);

$arr_srt_status_option = '';
foreach ($arr_srt_status as $key => $val) {
    if ($val) {
        $arr_srt_status_option .= "<option value='".$key."' >".$val."</option>";
    }
}

$arr_srt_room = array(
    1 => array(
        1 => '컨퍼런스룸C1',
        2 => '컨퍼런스룸C2',
        3 => '컨퍼런스룸C3',
        4 => '컨퍼런스룸C4',
        5 => '미팅룸M1',
        6 => '미팅룸M2',
        7 => '미팅룸M3',
        8 => '미팅룸M4',
        9 => '라운지',
        10 => '스튜디오',
    ),
    2 => array(
        1 => '컨퍼런스룸C1',
        2 => '미팅룸M1',
        3 => '미팅룸M2',
        4 => '미팅룸M3',
        5 => '미팅룸M4',
        6 => '미팅룸M5',
        7 => '라운지',
    ),
);

$arr_srt_room_option = '';
foreach ($arr_srt_room as $key => $val) {
    if ($val) {
        if ($key==1) {
            $arr_srt_room_option .= "<option value=''>===== 강남캠퍼스 =====</option>";
        } else {
            $arr_srt_room_option .= "<option value=''>===== 대전캠퍼스 =====</option>";
        }
        foreach ($arr_srt_room[$key] as $key2 => $val2) {
            if ($val2) {
                $arr_srt_room_option .= "<option value='".$key2."' >".$val2."</option>";
            }
        }
    }
}
