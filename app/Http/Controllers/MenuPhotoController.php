<?php

namespace App\Http\Controllers;

use App\Models\MenuPhoto;
use Illuminate\Http\Response;

class MenuPhotoController extends Controller
{
    public function __invoke(int $id): Response
    {
        $photo = MenuPhoto::findOrFail($id);

        // Foto baru selalu mendapat id baru, jadi aman di-cache lama
        return response(base64_decode($photo->data), 200, [
            'Content-Type' => $photo->mime,
            'Cache-Control' => 'public, max-age=31536000, s-maxage=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
