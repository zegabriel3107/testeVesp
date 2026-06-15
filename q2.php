<?php
$a1 = 1;
$a2 = 2;

$n = 10;
if($n < 3){
    echo "A série deve possuir pelo menos 3 termos.";
}else{
    echo "$a1 $a2";
    for($i = 3; $i <= $n; $i++){
        if($i % 2 == 0){
            $atual = $a1 + $a2;
        }else{
            $atual = $a1 - $a2;
        }
        echo $atual. " ";
        $a1 = $a2;
        $a2 = $atual;
    }
}

?>