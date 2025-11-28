<?php

namespace Database\Seeders;

use App\Models\Apartment;
use App\Models\ApartmentVideo;
use App\Models\Comic;
use App\Models\ComicCatalog;
use App\Utils\Utils;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravolt\Avatar\Avatar;

class ApartmentVideoSeeder extends Seeder
{
    protected string $table = 'apartment_videos';

    const VIDEO = [
        "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746345951/BELL_FIELDS_Single_Room_Apt_haq0p0.mp4",
        "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746346476/BELL_FIELDS_1-Bedroom_Apt_1_ydgl0e.mp4",
        "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746349405/BELL_FIELDS_2-Bedroom_Apt_kf73jc.mp4",
        "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746349422/BELL_FIELDS_3-Bedroom_Apt_skpoal.mp4",
        "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746349446/BELL_FIELDS_4-Bedroom_Apt_qzbeug.mp4",
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table($this->table)->insert([
            [
                'apartment_id' => 1,
                "url" => "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746345951/BELL_FIELDS_Single_Room_Apt_haq0p0.mp4",
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],[
                'apartment_id' => 2,
                "url" => "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746346476/BELL_FIELDS_1-Bedroom_Apt_1_ydgl0e.mp4",
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],[
                'apartment_id' => 3,
                "url" => "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746349405/BELL_FIELDS_2-Bedroom_Apt_kf73jc.mp4",
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],[
                'apartment_id' => 4,
                "url" => "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746349422/BELL_FIELDS_3-Bedroom_Apt_skpoal.mp4",
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],[
                'apartment_id' => 5,
                "url" => "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746349446/BELL_FIELDS_4-Bedroom_Apt_qzbeug.mp4",
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
        ]);
//        $apartments = Apartment::all();
//        foreach ($apartments as $apartment) {
//            ApartmentVideoDto::repo()->createModel([
//                'apartment_id' => $apartment->id,
//                "url" => "https://res.cloudinary.com/dy5wql9kj/video/upload/v1746173310/BELL_FIELDS_1-Bedroom_Apt_1_mpss71.mp4",
//                'created_at' => Carbon::now()->toDateTimeString(),
//                'updated_at' => Carbon::now()->toDateTimeString()
//            ]);
//        }
    }
}
