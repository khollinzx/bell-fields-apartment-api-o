<?php
/* -----------------------------------------------------------------------------------
  * Copyright (c) 2024 Princeps Credit Systems Limited
  * -----------------------------------------------------------------------------------
  * This code is the property of Princeps Credit Systems Limited. Unauthorized copying,
  * sharing, or use of this code, via any medium, is strictly prohibited
  * without express permission from Princeps Credit Systems Limited.
  * -----------------------------------------------------------------------------------
  * @package    [USER SERVICE/USER]
  * @author     [FOLAKUNMI AREMU]
  * @license    Proprietary
  * @version    1.0.0
  * @link       https://www.princepscreditsystemslimited.com
  */

namespace App\Utils;

use App\Base\Helpers\The;
use Illuminate\Support\Facades\Storage;

class AwsUploadToBucket
{
    /**
     * __construct
     */
    public function __construct()
    {}


    /**
     * Uploads a file to an S3 bucket and returns the public URL of the uploaded file
     *
     * @param $file The file to be uploaded
     * @param string $directory The S3 directory to store the file in. Defaults to 'uploads'
     * @return string The public URL of the uploaded file
     */
    public function uploadFile($file, string $directory = "uploads"): string
    {
        // Generate a unique file name
        $file_name = uniqid() . '.' . $file->getClientOriginalExtension();
        // Store the file in the specified S3 directory
        $file_path = $file->storeAs($directory, $file_name, 's3');
        // Return the file's public URL
        return Storage::disk('s3')->url($file_path);
    }
}
