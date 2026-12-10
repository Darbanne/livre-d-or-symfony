<?php

namespace App;

use Imagine\Gd\Imagine;
use Imagine\Image\Box;

class ImageOptimizer
{
    private  const MAX_WIDTH = 200;
    private  const MAX_HEIGHT = 150;

    private readonly Imagine $image;

    public function __construct(){
        $this->image = new Imagine();
    }

    public function resize(string $filename): void{
        $tab = getimagesize($filename);
        $iwidth = $tab[0];
        $iheight = $tab[1];
        $ratio  = $iwidth / $iheight;
        $width  = self::MAX_WIDTH;
        $height = self::MAX_HEIGHT;
        if ($width / $height > $ratio) {
            $width = $height * $ratio;
        }
        else{
            $height = $width / $ratio;
        }

        $photo = $this->image->open($filename);
        $photo->resize(new Box($width, $height))->save($filename);
    }
}
