<?php
$prices = [8000, 5000, 15000, 3000, 12000];
$total = array_sum($prices);
echo $total;
$count = 0;
foreach ($prices as $price){
    if($price > 7000){
        $count ++ ;
    }
}
echo "<br>";
echo $count;