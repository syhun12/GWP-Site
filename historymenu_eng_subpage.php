<?php
/* menu */
$sql = "select * from menu_t where depth = 1 and m_name = '{$m_name}' ";
$menu1 = $DB->fetch_assoc($sql);
$sql = "select * from menu_t where depth = 1 order by m_order ";
$list1 = $DB->select_query($sql);
$sql = "select * from menu_t where depth = 2 and parent_idx = {$menu1['idx']} order by m_order ";
$list2 = $DB->select_query($sql);
?>
<div class="d-flex w-100 submenu-bg" style="border: 1px solid #ddd">
    <div class="homebtn-subpage" onclick="move_url('<?= CDN_HTTP ?>')">
        <div class="d-table-cell v-align-middle"><i class="xi-home"></i></div>
    </div>
    <div>
        <select name="cate_mn1" id="cate_mn1" class="form-select select bg-transparent">
            <?
            if(count($list1)>0){
                foreach ($list1 as $row1){
                    if($row1['m_name_eng']=='PLATFORM'){ continue; }
                    $selected1 = '';
                    if($mn_num1==$row1['m_order']){ $selected1 = 'selected'; }
                    echo '<option value="'.$row1['m_link_eng'].'" '.$selected1.' >'.$row1['m_name_eng'].'</option>';
                }
            }
            ?>
        </select>
    </div>
    <div>
        <select name="cate_mn2" id="cate_mn2" class="form-select select bg-transparent">
            <?
            if($menu1['idx']==3){
                // Portfolio의 경우, 카테고리 노출
                $sql_cate = "select * from reference_cate_t order by c_order, idx ";
                $list_cate = $DB->select_query($sql_cate);
                $selected2 = '';
                if(count($list_cate)>0){
                    foreach ($list_cate as $cate){
                        if($_REQUEST['cate']==$cate['cate_val']){
                            $selected2 = 'selected';
                        }else{
                            $selected2 = '';
                        }
                        $url_cate = CDN_HTTP."/reference1_eng.php?cate=".$cate['cate_val'];
                        echo '<option value="'.$url_cate.'" '.$selected2.' >'.$cate['cate_view_eng'].'</option>';
                    }
                }

            }else if(count($list2)>0){
                foreach ($list2 as $row2){
                    $selected2 = '';
                    if($mn_num2==$row2['m_order']){ $selected2 = 'selected'; }
                    echo '<option value="'.$row2['m_link_eng'].'" '.$selected2.' >'.$row2['m_name_eng'].'</option>';
                }
            }
            ?>
        </select>
    </div>
</div>