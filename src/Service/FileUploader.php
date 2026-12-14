<?php

namespace App\Service;

use Imagick;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

final class FileUploader
{

    private const HEIC_MIME_TYPES = ['image/heic', 'image/heif'];

    public function __construct(
        #[Autowire('%kernel.project_dir%/public/uploads/cars')]
        private readonly string $targetDirectory,
        private readonly SluggerInterface $slugger,
    ) {}

    public function upload(UploadedFile $file): string
    {
        $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $baseName = $this->slugger->slug($original)->lower() . '-' . uniqid();

        if ($this->isHeic($file)) {
            return $this->convertToJpeg($file, $baseName);
        }

        $name = $baseName . '.' . $file->guessExtension();
        $file->move($this->targetDirectory, $name);

        return $name;
    }

    private function isHeic(UploadedFile $file): bool
    {
        return \in_array($file->getMimeType(), self::HEIC_MIME_TYPES, true)
            || \in_array(strtolower($file->getClientOriginalExtension()), ['heic', 'heif'], true);
    }

    private function convertToJpeg(UploadedFile $file, string $baseName): string
    {
        if (!\extension_loaded('imagick') || !Imagick::queryFormats('HEIC')) {
            throw new \RuntimeException('Imagick avec support HEIC est requis pour convertir ce fichier.');
        }

        $name = $baseName . '.jpg';

        $image = new \Imagick($file->getPathname());
        $image->autoOrient();
        $image->setImageFormat('jpeg');
        $image->setImageCompressionQuality(85);
        $image->stripImage();
        (new Filesystem())->mkdir($this->targetDirectory);

        $image->writeImage($this->targetDirectory . '/' . $name);
        $image->clear();

        return $name;
    }

    public function remove(?string $filename): void
    {
        if ($filename === null || str_starts_with($filename, 'http')) {
            return;
        }

        (new Filesystem())->remove($this->targetDirectory . '/' . $filename);
    }
}
