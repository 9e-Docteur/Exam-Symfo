<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

final class FileUploader
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/public/uploads/cars')]
        private readonly string $targetDirectory,
        private readonly SluggerInterface $slugger,
    ) {}

    public function upload(UploadedFile $file): string
    {
        $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = $this->slugger->slug($original)->lower() . '-' . uniqid() . '.' . $file->guessExtension();

        $file->move($this->targetDirectory, $name);

        return $name;
    }
}
