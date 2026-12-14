<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class TenantPhotoValidation
{
    public static function isTooLarge(mixed $file): bool
    {
        return $file instanceof UploadedFile
            && ($file->getError() === UPLOAD_ERR_INI_SIZE
                || $file->getError() === UPLOAD_ERR_FORM_SIZE
                || $file->getSize() > 2048 * 1024);
    }

    public static function rules(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            static function (string $attribute, mixed $value, \Closure $fail): void {
                if (! $value instanceof UploadedFile || ! $value->isValid()) {
                    return;
                }

                $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($value->getRealPath());
                if (! in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                    $fail('Berkas harus berupa gambar JPG, PNG, atau WEBP yang valid.');
                }
            },
            'max:2048',
        ];
    }

    public static function messages(): array
    {
        return [
            'id_photo.required' => 'Foto identitas wajib diunggah.',
            'id_photo.image' => 'Berkas harus berupa gambar yang valid.',
            'id_photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'id_photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
