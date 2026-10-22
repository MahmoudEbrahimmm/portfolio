<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait UploadImageTrait
{
    /**
     * Upload an image to public/uploads/photo/ with auto-compression and directory creation.
     *
     * @param UploadedFile|null $file
     * @param string $folder Relative path inside public/
     * @param string|null $oldImage Relative path of old image to delete
     * @param int $maxWidth Max width to resize if GD is enabled
     * @param int $quality JPEG/WebP quality (0-100)
     * @return string|null Relative public path of the uploaded file
     */
    public function uploadImage(?UploadedFile $file, string $folder = 'uploads/photo', ?string $oldImage = null, int $maxWidth = 1920, int $quality = 85): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        // 1. Destination directory in public/
        $destinationPath = public_path($folder);
        if (!File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        // 2. Generate clean unique filename
        $extension = strtolower($file->getClientOriginalExtension());
        if (empty($extension)) {
            $extension = 'jpg';
        }

        $filename = 'proj_' . time() . '_' . Str::random(10) . '.' . $extension;
        $targetFile = $destinationPath . '/' . $filename;

        // 3. Delete old image if exists
        $this->deleteOldImage($oldImage);

        // 4. Optimize with GD if possible, otherwise move directly
        $uploaded = false;
        if (extension_loaded('gd') && in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            try {
                $filePath = $file->getRealPath();
                $imageInfo = @getimagesize($filePath);

                if ($imageInfo) {
                    $width = $imageInfo[0];
                    $height = $imageInfo[1];
                    $mime = $imageInfo['mime'];

                    $srcImage = null;
                    switch ($mime) {
                        case 'image/jpeg':
                            $srcImage = @imagecreatefromjpeg($filePath);
                            break;
                        case 'image/png':
                            $srcImage = @imagecreatefrompng($filePath);
                            break;
                        case 'image/webp':
                            $srcImage = @imagecreatefromwebp($filePath);
                            break;
                    }

                    if ($srcImage) {
                        // Calculate aspect ratio
                        if ($width > $maxWidth) {
                            $newWidth = $maxWidth;
                            $newHeight = (int) round(($height / $width) * $maxWidth);
                        } else {
                            $newWidth = $width;
                            $newHeight = $height;
                        }

                        $dstImage = imagecreatetruecolor($newWidth, $newHeight);

                        // Preserve transparency for PNG and WebP
                        if ($mime == 'image/png' || $mime == 'image/webp') {
                            imagealphablending($dstImage, false);
                            imagesavealpha($dstImage, true);
                            $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
                            imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);
                        }

                        imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                        // Save optimized image
                        if ($extension === 'png') {
                            imagepng($dstImage, $targetFile, 6);
                        } elseif ($extension === 'webp' && function_exists('imagewebp')) {
                            imagewebp($dstImage, $targetFile, $quality);
                        } else {
                            imagejpeg($dstImage, $targetFile, $quality);
                        }

                        imagedestroy($srcImage);
                        imagedestroy($dstImage);
                        $uploaded = true;
                    }
                }
            } catch (\Throwable $e) {
                // If GD fails for any reason, fall back to standard move
                $uploaded = false;
            }
        }

        if (!$uploaded) {
            $file->move($destinationPath, $filename);
        }

        // Return relative path from public folder
        return trim($folder, '/') . '/' . $filename;
    }

    /**
     * Delete an old image safely from the filesystem.
     *
     * @param string|null $oldImagePath
     * @return void
     */
    public function deleteOldImage(?string $oldImagePath): void
    {
        if (empty($oldImagePath)) {
            return;
        }

        // Avoid deleting default placeholders or external links
        if (str_starts_with($oldImagePath, 'http') || str_contains($oldImagePath, 'porto.jpg') || str_contains($oldImagePath, 'm1.jpg')) {
            return;
        }

        // Check if in public/
        $publicFilePath = public_path($oldImagePath);
        if (File::exists($publicFilePath) && is_file($publicFilePath)) {
            @unlink($publicFilePath);
            return;
        }

        // Check if in storage/app/public/
        $storageFilePath = storage_path('app/public/' . $oldImagePath);
        if (File::exists($storageFilePath) && is_file($storageFilePath)) {
            @unlink($storageFilePath);
        }
    }
}
