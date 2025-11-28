<?php

namespace Database\Seeders;

use App\Models\Apartment;
use App\Models\ApartmentImage;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApartmentImageSeeder extends Seeder
{
    protected string $table = 'apartment_images';

    const IMAGES = [
        "Lily Apartment" => [
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754999137/Single_Room_x5qedj.jpg",
        ],
        "Daisy Apartment" => [
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754999023/self_con_living_room4_cw33uc.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754999025/self_con_living_room6_tostfr.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754999033/self_con_kitchen_e3xkid.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754999028/self_con_BD_room_r7fjdq.jpg",
        ],
        "Holly Apartment" => [
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754999078/2_BD_room_kitchen1_eyig9u.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754999106/2_BD_room8_-_Copy_khdicx.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754999096/2_BD_room3_-_Copy_g2xpyi.jpg",
        ],
        "Tulip Apartment" => [
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1746349941/3_BD_living_room_pic2-min_te4ids.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1746349942/3_BD_kitchen_pic1-min_cg33if.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1746349937/3_BD_master_room_pic1-min_npalqb.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1746349939/3_BD_master_room_pic2-min_bkep1n.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1746349938/3_BD_master_room_pic3-min_nnr35l.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1746349941/3_BD_master_room_pic5-min_zn1pzz.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754998889/3_bedroom21_-_Copy_wfkpcb.jpg",
        ],
        "Rose Apartment" => [
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754998977/4_bedroom11_x8nshe.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754998974/4_BD_master_room1_j6nzup.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754998970/4_BD_kitchen_6_-_Copy_wlhwbf.jpg",
            "https://res.cloudinary.com/dy5wql9kj/image/upload/v1754998964/4_BD_living_room6_qrxijj.jpg",
        ],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (self::IMAGES as $key => $images) {
            $apartment = Apartment::repo()->findSingleByWhereClause(['name' => $key]);
            if ($apartment) {

                Log::error(json_encode($apartment->id));
                ApartmentImage::where(['apartment_id' => $apartment->id])->delete();
                $data = collect($images)->map(function ($image) use ($apartment) {
                    return [
                        'url' => $image,
                        'apartment_id' => $apartment->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                });
                Log::error(json_encode($data->toArray()));
                ApartmentImage::insert($data->toArray());
            }
        }
    }
}
