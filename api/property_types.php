<?php
header('Content-Type: application/json');
echo json_encode(['success'=>true, 'data'=>[
  ['id'=>'sell','name'=>'Sell'],
  ['id'=>'rent','name'=>'Rent']
]]); 




