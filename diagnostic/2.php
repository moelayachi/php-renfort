<?php

function formatPrix($centimes){
   $Mad = $centimes / 100;
return $Mad;
}
echo formatPrix(8000) .' MAD';
