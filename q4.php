<?php
$v = [3,5,7,2,8,10,4,6,1,9];
for($i= 0; $i< 10; $i++){
   for($j = $i + 1; $j < 10; $j++){
      if($v[$i] < $v[$j]){
         $temp = $v[$i];
         $v[$i] = $v[$j];
         $v[$j] = $temp;
      }else{
         //não faz nada
      }
   }
}
//exibir vetor 
echo "Vetor em ordem decrescente.<br> <br>";
for($i =0; $i < 10; $i++){
   echo $v[$i]."";
}
?>