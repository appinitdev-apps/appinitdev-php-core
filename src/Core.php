<?php
namespace AppInitDev;
final class Core {
 public static function interpolate(float $x0,float $y0,float $x1,float $y1,float $x):float{if($x0==$x1)throw new \InvalidArgumentException('x0=x1');return $y0+($x-$x0)*($y1-$y0)/($x1-$x0);}
 public static function dot(array $a,array $b):float{if(!$a||count($a)!==count($b)||count($a)>10000)throw new \InvalidArgumentException('Dimensions');$sum=0;foreach(array_values($a) as $i=>$v){$z=array_values($b)[$i];if(!is_numeric($v)||!is_numeric($z)||!is_finite((float)$v)||!is_finite((float)$z))throw new \InvalidArgumentException('Numeric');$sum+=$v*$z;}return $sum;}
 public static function contrast(string $a,string $b):float{$lum=function($h){if(!preg_match('/^#[0-9a-f]{6}$/i',$h))throw new \InvalidArgumentException('HEX');$v=[];foreach([1,3,5] as $i){$x=hexdec(substr($h,$i,2))/255;$v[]=$x<=.04045?$x/12.92:(($x+.055)/1.055)**2.4;}return .2126*$v[0]+.7152*$v[1]+.0722*$v[2];};$x=$lum($a);$y=$lum($b);return (max($x,$y)+.05)/(min($x,$y)+.05);}
 public static function sha256(string $s):string{return hash('sha256',$s);}
 public static function jsonMin(string $s):string{return json_encode(json_decode($s,false,512,JSON_THROW_ON_ERROR),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);}
 public static function percentChange(float $a,float $b):float{if($a==0)throw new \InvalidArgumentException('Zero');return ($b-$a)/$a*100;}
}
