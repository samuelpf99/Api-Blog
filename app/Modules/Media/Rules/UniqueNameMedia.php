<?php

namespace App\Modules\Media\Rules;

use App\Modules\Media\Models\Media;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueNameMedia implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Buscar todos los registros que comiencen con el valor + extensión
        $medias = Media::query()
            ->where('filename', 'like', $value . '.%')
            ->get();

        foreach ($medias as $media) {
            $nameWithoutExtension = pathinfo($media->filename, PATHINFO_FILENAME);

            if ($nameWithoutExtension === $value) {
                $fail('The ' . $attribute . ' has already been taken.');
                return;
            }
        }
    }
}
