<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\CarForSaleImagesModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    protected function uploadImages($images,$folderName )
    {
        foreach ($images as $image) {
            $carColorId = $image['car_color_id'];
            $fileName = $image['url'];

            $filePath = 'images/' . $folderName . '/' . $fileName;

            $fileContent = file_get_contents(public_path("seedImages/$fileName"));
            Storage::disk('public')->put($filePath, $fileContent);

            $imageUrl = asset('storage/' . $filePath);
//            $imageUrls[] = $imageUrl;

            CarForSaleImagesModel::create([
                'car_color_id' => $carColorId,
                'url' => $imageUrl,
            ]);
        }

    }
}
