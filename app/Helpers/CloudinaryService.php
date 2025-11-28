<?php


namespace App\Helpers;


use App\Models\User;
use Carbon\Carbon;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Exception\ApiError;
use Cloudinary\Cloudinary;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    /**
     * path $string
     */
    const DEFAULT_PATH = "bellfieldsapartments/images";

    /**
     * path for comics = 'ToonCentral/users/creators/collinsbenson0039/comics/comic-title/chapter1/comic-images-string'
     * or
     * path for profile = 'ToonCentral/users/creators/collinsbenson0039/profile/images/profile-images-string'
     * Upload to Cloudinary
     * @param $file
     * @param string $path
     * @return ApiResponse
     * @throws ApiError
     */
    public static function uploadFileToCloud($file, string $path = self::DEFAULT_PATH): ApiResponse
    {
//        return $file->storeOnCloudinary(env("CLOUDINARY_UPLOAD_PRESET")."-".env("APP_ENV")."/{$path}")->getSecurePath();
        return (new Cloudinary())->uploadApi()->upload($file->getRealPath());
    }
}
