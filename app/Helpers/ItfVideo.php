<?php // Code within app\Helpers\ItfVideo.php
namespace App\Helpers;

class ItfVideo
{
    public static function createThumb($videopath="",$thumnailpath="")
    {
	    $FFMPEGSTR = "/usr/bin/ffmpeg";

	//echo $videopath."******".$thumnailpath;die;


        $cmd = $FFMPEGSTR.' -i '.$videopath.' -ss 00:00:02 -vframes 1 -filter:v scale="620:-1"  -vcodec png -y '.$thumnailpath.'  2> /dev/null';
	//$FFMPEGSTR = "/usr/local/bin/ffmpeg";'
	    try{
		   //die($cmd);
		$res = exec($cmd);
	}catch(Exception $e){
		echo "<pre>Issue";print_r($e);die;
	}
	//echo exec('whoami');die;
	return $res;    
	//echo $res."ASDF".$cmd;die;
    }

    public static function randomString($length=3) {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
     }
}
