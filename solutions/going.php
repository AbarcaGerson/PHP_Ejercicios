<?php

function going($n) {
    $res = 1;
    $del = 1;

    for($i=$n;$i>1;$i--){
      $del /= $i;
      $res += $del;
    }

    return substr($res,0,8);
}
