<?php

class ProfilePhotoService
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private string $uploadDirectory;

    public function __construct()
    {
        $this->uploadDirectory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'profiles';
    }

    public function store(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Select a valid profile photo.');
        }
        if (!is_uploaded_file($file['tmp_name'] ?? '')) {
            throw new InvalidArgumentException('The profile photo upload was invalid.');
        }
        if (($file['size'] ?? 0) > self::MAX_SIZE) {
            throw new InvalidArgumentException('Profile photo must be 2 MB or smaller.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!isset(self::MIME_TYPES[$mime])) {
            throw new InvalidArgumentException('Only JPG, PNG and WEBP photos are allowed.');
        }

        if (!is_dir($this->uploadDirectory) && !mkdir($this->uploadDirectory, 0755, true) && !is_dir($this->uploadDirectory)) {
            throw new RuntimeException('Could not create the profile photo directory.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . self::MIME_TYPES[$mime];
        $destination = $this->uploadDirectory . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Could not save the profile photo.');
        }

        return 'uploads/profiles/' . $filename;
    }

    public function delete(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'uploads/profiles/')) {
            return;
        }
        $filename = basename($path);
        if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)) {
            return;
        }
        $file = $this->uploadDirectory . DIRECTORY_SEPARATOR . $filename;
        if (is_file($file)) {
            unlink($file);
        }
    }
}
