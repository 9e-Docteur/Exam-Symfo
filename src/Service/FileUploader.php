<?php

namespace App\Service;

use Imagick;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

/**
 * Service de gestion des images des voitures.
 *
 * Il génère un nom de fichier unique et sûr, déplace le fichier dans public/uploads/cars,
 * convertit les photos HEIC (iPhone) en JPEG et supprime les anciens fichiers.
 * Il est injecté automatiquement (autowiring) dans les contrôleurs qui en ont besoin.
 */
final class FileUploader
{

    /** Types MIME des images HEIC/HEIF (format photo des iPhone), à convertir en JPEG. */

    private const HEIC_MIME_TYPES = ['image/heic', 'image/heif'];

    /**
     * @param string           $targetDirectory Dossier de stockage des images (public/uploads/cars), injecté via #[Autowire]
     * @param SluggerInterface $slugger         Nettoie le nom d'origine du fichier (accents, espaces, caractères spéciaux)
     */
    public function __construct(
        #[Autowire('%kernel.project_dir%/public/uploads/cars')]
        private readonly string $targetDirectory,
        private readonly SluggerInterface $slugger,
    ) {}

    /**
     * Enregistre un fichier uploadé dans le dossier des images.
     *
     * Le nom final est composé du nom d'origine slugifié et d'un identifiant unique (uniqid()),
     * ce qui évite les collisions et les caractères dangereux. Les fichiers HEIC sont convertis en JPEG.
     *
     * @param UploadedFile $file Fichier reçu depuis le formulaire
     *
     * @return string Nom du fichier enregistré, à stocker en base (ex : bmw-m3-65a1f2c3.jpg)
     *
     * @throws \Symfony\Component\HttpFoundation\File\Exception\FileException Si le déplacement du fichier échoue
     * @throws \RuntimeException Si un fichier HEIC est envoyé et qu'Imagick (avec support HEIC) n'est pas disponible
     */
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

    /**
     * Indique si le fichier est une image HEIC/HEIF, d'après son type MIME ou son extension.
     *
     * @param UploadedFile $file Fichier à tester
     *
     * @return bool true si le fichier doit être converti en JPEG
     */
    private function isHeic(UploadedFile $file): bool
    {
        return \in_array($file->getMimeType(), self::HEIC_MIME_TYPES, true)
            || \in_array(strtolower($file->getClientOriginalExtension()), ['heic', 'heif'], true);
    }

    /**
     * Convertit une image HEIC en JPEG avec Imagick et l'enregistre dans le dossier des images.
     *
     * L'image est redressée (orientation EXIF), compressée à 85 % et ses métadonnées sont supprimées
     * (stripImage) pour alléger le fichier et retirer les données personnelles, comme la position GPS.
     *
     * @param UploadedFile $file     Fichier HEIC reçu
     * @param string       $baseName Nom de base déjà slugifié et rendu unique (sans extension)
     *
     * @return string Nom du fichier JPEG créé
     *
     * @throws \RuntimeException Si l'extension Imagick ou le support HEIC est absent
     */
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

    /**
     * Supprime une image du disque.
     *
     * Ne fait rien si le nom est null ou s'il s'agit d'une URL externe (images des fixtures),
     * car ces fichiers ne sont pas stockés sur le serveur.
     *
     * @param string|null $filename Nom du fichier à supprimer (tel qu'enregistré en base)
     */
    public function remove(?string $filename): void
    {
        if ($filename === null || str_starts_with($filename, 'http')) {
            return;
        }

        (new Filesystem())->remove($this->targetDirectory . '/' . $filename);
    }
}
