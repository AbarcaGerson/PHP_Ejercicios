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

return [
    'title' => 'Going to zero or to infinity?',
    'topic' => 'Números',
    'summary' => 'Suma los factoriales hasta n y los divide entre n!, sin desbordar con números grandes.',
    'kyu' => 5,
    'kata' => '55a29405bc7d2efaff00007c',
    'examples' => [
        [[200], '1.005025'],
        [[5], '1.275'],
    ],
];
