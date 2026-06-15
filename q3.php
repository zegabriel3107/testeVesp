<?php
//vetor armasenando os numeros
 $padrao = [1,2,3,4,5];
//for faz o sistema
for($i = 0; $i <= 5; $i++){
    for($j = 0; $j <5; $j++){
           $padrao[$i] = $padrao[$i] + $padrao[$j];     
            $padrao[$i] = $padrao[$i] - $padrao[$j];
            $padrao[$i] = $padrao[$i] - $padrao[$j];   
           }  
           
           }
    


?>