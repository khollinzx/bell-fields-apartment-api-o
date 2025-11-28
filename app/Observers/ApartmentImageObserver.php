<?php

namespace App\Observers;

use App\Models\ApartmentImage;

class ApartmentImageObserver
{
    public function created(ApartmentImage $apartmentImage)
    {
        $apartmentImage->url = "https://cw-api-docs.s3.amazonaws.com/". $apartmentImage->url;
        $apartmentImage->save();
    }
    public function updated(ApartmentImage $apartmentImage)
    {
        $apartmentImage->url = "https://cw-api-docs.s3.amazonaws.com/". $apartmentImage->url;
        $apartmentImage->save();
    }
}
