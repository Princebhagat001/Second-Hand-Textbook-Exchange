<?php

class BookImages
{
    private const DIRECTORY = __DIR__ . '/../uploads/books/';
    private const TYPES = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];

    public static function upload(array $files, int $kept): array
    {
        $pending = [];
        if (!is_array($files['error'] ?? [])) {
            throw new RuntimeException('Choose images using the upload field.');
        }

        foreach ($files['error'] ?? [] as $i => $error) {
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($kept + count($pending) >= 3) {
                throw new RuntimeException('Keep up to 3 images per listing. Remove an existing image to add another.');
            }
            if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($files['tmp_name'][$i])) {
                throw new RuntimeException('Upload failed. Choose images up to 2 MB each and try again.');
            }

            $tmp = $files['tmp_name'][$i];
            if (filesize($tmp) > 2 * 1024 * 1024) {
                throw new RuntimeException('Each image must be 2 MB or smaller.');
            }

            $extension = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
            if (!isset(self::TYPES[$extension]) || self::TYPES[$extension] !== $mime
                || (@getimagesize($tmp)['mime'] ?? null) !== $mime) {
                throw new RuntimeException('Choose a genuine PNG, JPG or JPEG image with the matching extension.');
            }

            $name = uploadedImageName($mime);
            $pending[$name] = $tmp;
        }

        if ($pending && !is_dir(self::DIRECTORY) && !@mkdir(self::DIRECTORY, 0755, true) && !is_dir(self::DIRECTORY)) {
            throw new RuntimeException('The upload folder is unavailable.');
        }

        $saved = [];
        foreach ($pending as $name => $tmp) {
            if (!@move_uploaded_file($tmp, self::DIRECTORY . $name)) {
                self::remove($saved);
                throw new RuntimeException('The image could not be saved. Please try again.');
            }
            $saved[] = $name;
        }
        return $saved;
    }

    public static function remove(array $names): void
    {
        foreach ($names as $name) {
            $path = self::DIRECTORY . basename($name);
            if (is_file($path) && !@unlink($path)) {
                error_log('BookVerse could not remove image ' . basename($name));
            }
        }
    }
}
