<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * Миниатюра 350×200 (contain) + водяной знак (название рецепта).
 */
class ImageService
{
    public function makeThumbnail(string $relativePath, string $recipeTitle, string $thumbRelativePath): string
    {
        $manager = new ImageManager(new Driver());
        $full = Storage::disk('public')->path($relativePath);

        $thumb = $manager->read($full)->contain(350, 200);

        $thumb->text($recipeTitle, 340, 190, function ($font) {
            $font->size(14);
            $font->color('ffffff');
            $font->align('right');
            $font->valign('bottom');
        });

        $dest = Storage::disk('public')->path($thumbRelativePath);
        @mkdir(dirname($dest), 0755, true);
        $thumb->toWebp(80)->save($dest);

        return $thumbRelativePath;
    }
}
