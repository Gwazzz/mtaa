<?php

namespace App\Services;

use Exception;

class UploadService
{
    /**
     * Allowed image extensions
     */
    private array $allowed = [
        'jpg',
        'jpeg',
        'png',
        'webp'
    ];

    /**
     * Maximum upload size (5 MB)
     */
    private int $maxSize = 5 * 1024 * 1024;

    /**
     * Upload a single image.
     *
     * @param array  $file      $_FILES['...']
     * @param string $directory uploads subfolder
     *
     * @return string Saved filename
     *
     * @throws Exception
     */
    public function uploadImage(array $file, string $directory): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Upload failed.");
        }

        if ($file['size'] > $this->maxSize) {
            throw new Exception("Image exceeds 5 MB.");
        }

        $extension = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $this->allowed)) {
            throw new Exception("Only JPG, PNG and WEBP are allowed.");
        }

        $filename = uniqid('', true) . '.' . $extension;

        $target = __DIR__
            . "/../../uploads/"
            . trim($directory, '/')
            . "/"
            . $filename;

        if (!is_dir(dirname($target))) {
            mkdir(dirname($target), 0777, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new Exception("Unable to save uploaded image.");
        }

        return $filename;
    }

    /**
     * Upload multiple images.
     *
     * @param array  $files
     * @param string $directory
     *
     * @return array
     */
    public function uploadMultiple(array $files, string $directory): array
    {
        $uploaded = [];

        foreach ($files['name'] as $i => $name) {

            if (empty($name)) {
                continue;
            }

            $file = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];

            $uploaded[] = $this->uploadImage($file, $directory);
        }

        return $uploaded;
    }

    /**
     * Delete image.
     */
    public function delete(string $directory, string $filename): bool
    {
        $path = __DIR__
            . "/../../uploads/"
            . trim($directory, '/')
            . "/"
            . $filename;

        if (file_exists($path)) {
            return unlink($path);
        }

        return false;
    }

    /**
     * Logo upload.
     */
    public function uploadLogo(array $file): string
    {
        return $this->uploadImage($file, 'logos');
    }

    /**
     * Cover upload.
     */
    public function uploadCover(array $file): string
    {
        return $this->uploadImage($file, 'covers');
    }

    /**
     * Gallery upload.
     */
    public function uploadGallery(array $files): array
    {
        return $this->uploadMultiple($files, 'gallery');
    }

    /**
     * Avatar upload.
     */
    public function uploadAvatar(array $file): string
    {
        return $this->uploadImage($file, 'avatars');
    }

    /**
     * Category icon upload.
     */
    public function uploadCategoryImage(array $file): string
    {
        return $this->uploadImage($file, 'categories');
    }
}