<?php
$cutp = 1;
function money($spcoins){
    global $cutp;
    if($spcoins <= 10){
        $return =  "身无分文-一文不名，无足轻重";
    }elseif($spcoins >= 10 and $spcoins <= 50){
        $return =  "草根玩家-初入江湖，潜力待掘";
    }elseif($spcoins > 50 and $spcoins <= 300){
        $return =  "初露锋芒-小荷才露尖尖角";
    }elseif($spcoins > 300 and $spcoins <= 1000){
        $return =  "小康之家-虽比平人，仍需努力，节约用钱";
    }elseif($spcoins > 1000 and $spcoins <= 5000){
        $return =  "一方富豪-财源广进，富甲一方，勤俭持家";
    }elseif($spcoins > 5000 and $spcoins <= 10000){
        $return =  "豪门望族-家财万贯，声名显赫，权势并重";
    }elseif($spcoins > 10000 and $spcoins <= 25000){
        $return =  "富可敌国-金玉满堂，富甲天下，财大气粗";
    }elseif($spcoins > 25000 and $spcoins <= 80000){
        $return =  "权倾天下-权势滔天，一呼百应，威震四方";
        $cutp = 0.95;
    }elseif($spcoins > 80000 and $spcoins <= 500000){
        $return =  "百年基业-基业长青，世代相传，家声远扬";
        $cutp = 0.9;
    }elseif($spcoins > 500000 and $spcoins <= 1000000){
        $return =  "千年基业-源远流长，家声显赫，根深叶茂";
        $cutp = 0.8;
    }elseif($spcoins > 1000000){
        $s_spcoins = $spcoins/1000000;
        if($s_spcoins >= 1 and $s_spcoins <= 50){
            $return =  "万万年基业-岁月悠悠，永世长存，历久弥新";
        }elseif($s_spcoins > 50 and $s_spcoins <= 120){
            $return =  "王-新晋富翁-新星升起，光芒万丈，财星高照";
            $cutp = 0.6;
        }elseif($s_spcoins > 120 and $s_spcoins <= 300){
            $return =  "王-主宰-星位显赫，主宰乾坤，星辉璀璨";
            $cutp = 0.4;
        }elseif($s_spcoins > 300 and $s_spcoins <= 660){
            $return =  "尊-万劫之主-历经沧桑，万劫不灭，尊贵无极";
            $cutp = 0.2;
        }elseif($s_spcoins > 660 and $s_spcoins <= 1350){
            $return =  "尊-无敌至尊-至高无上，独步天下，威名远播";
            $cutp = 0.1;
        }elseif($s_spcoins > 1350 and $s_spcoins < 2500){
            $return =  "帝-禁忌主宰-帝威赫赫，禁忌之尊，威慑千寰";
            $cutp = 0;
        }elseif($s_spcoins >= 2500){
            $return =  "永恒-超凡脱俗-超脱尘世，永恒不灭，仙风道骨";
            $cutp = 0;
        }
    }
    $aryh = array(
    "headf"=> $return,
    "cutp"=> $cutp,
);
    return $aryh;
}