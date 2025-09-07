<?php

namespace App\Jobs;

use App\Models\GalleryMedia;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessGalleryImage implements ShouldQueue
{
    use Dispatchable, Queueable;

    protected $tempPath, $galleryId;

    public function __construct($tempPath, $galleryId)
    {
        $this->tempPath = $tempPath;
        $this->galleryId = $galleryId;
    }

    public function handle()
    {
        $storagePath = storage_path('app/' . $this->tempPath);
        $extension = pathinfo($this->tempPath, PATHINFO_EXTENSION);
        $file_name = hexdec(uniqid()) . '.jpg';
        $publicPath = public_path('upload/gallery/' . $file_name);

        if (in_array(strtolower($extension), ['heic', 'heif'])) {
            try {
                $imagick = new \Imagick();
                $imagick->readImage($storagePath);
                $imagick->setImageFormat('jpg');
                $imagick->writeImage($publicPath);
                $imagick->clear();
                $imagick->destroy();

                // Resize and compress
                Image::make($publicPath)
                    ->resize(900, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })
                    ->encode('jpg', 50)
                    ->save($publicPath);
            } catch (\Exception $e) {
                // optionally log error
            }
        } else {
            Image::make($storagePath)
                ->resize(900, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('jpg', 50)
                ->save($publicPath);
        }

        // Save to DB
        $media = new GalleryMedia();
        $media->image = 'upload/gallery/' . $file_name;
        $media->gallery_id = $this->galleryId;
        $media->save();

        // Clean up temp file
        Storage::delete($this->tempPath);
    }
}
