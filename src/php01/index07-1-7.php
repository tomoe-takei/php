<?php

function triangle($base,$height)
{
  $total = $base * $height / 2 ;
  return $total;
}

function square($base,$height)
{
  $total = $base * $height ;
  return $total;
}

function trapezoid($TopBase,$BottomBase,$height)
{
  $total = ($TopBase + $BottomBase) * $height / 2 ;
  return $total;
}

$total = triangle(4,2);
echo $total . '<br />';

$total = square(5,5);
echo $total . '<br />';

$total = trapezoid(5,6,4);
echo $total;






