<?php 
require_once 'unicode.php';

function textformat($string){

    if (utf8_encode($string)==$string) {
        
        global $font, $isBn;
        $isBn = 0;
        $font = 'fonts/arial.ttf';
        return $string;

    }
    else{

        global $font, $isBn;
        $isBn = 1;
        $font = 'fonts/sutonnyMJ.TTF';
        $bangla = mirazmac\Unicode2Bijoy::convert($string);
        return $bangla;

    }
    
}

$imgsrc = 'https://play.gamehobe.com/YamahaLoveRides/game/generator/sharebg.png';

if(isset($_GET['data']))
{

    
    $data = explode(',',$_GET['data']);
    $name = $data[0];
    $score = $data[1];

    $img = imagecreatefrompng($imgsrc);
    $black = imagecolorallocate($img, 0, 0, 0);
    $white = imagecolorallocate($img, 255, 255, 255);
 
           // $name = textformat($name);
            $angle1 = 0;
          
            $y1_axis = 310;
            $font = 'fonts/arial.ttf';

            // if($isBn){
            //     $font_size = 18;
            //     $txt = wordwrap($name,35,"\n\n");
            //     $image_width = imagesx($img);
            //     $text_bound = imageftbbox($font_size, 0, $font, $txt);
            //     $text_width =  $text_bound[2] - $text_bound[0]; 
            //     $start_x_offset = ($image_width - $text_width) / 2 - 150;
            //     imagettftext($img, $font_size, $angle1, $start_x_offset, $y1_axis, $black, $font, $txt);    
            // }
            // else
            
            {
                $font_size = 30;
                $txt = wordwrap($name,30,"\n");
                $image_width = imagesx($img);
                $text_bound = imageftbbox($font_size, 0, $font, $txt);
                $text_width =  $text_bound[2] - $text_bound[0]; 
                $start_x_offset = ($image_width - $text_width) / 2 + ($image_width - $text_width) / 4;
                imagettftext($img, $font_size, $angle1, $start_x_offset, $y1_axis, $white, $font, $txt);

                $start_x_offsetscore = 980;
                imagettftext($img, 25, $angle1, $start_x_offsetscore, 400, $white, $font, $score);
            }

 


    header('Content-type: image/jpeg');
    imagejpeg($img);
            
          

}

   
?>
