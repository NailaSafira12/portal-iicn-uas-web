<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorageService
{
    /**
     * Store an uploaded image to local public disk or Supabase Storage (when configured).
     */
    public function store(UploadedFile $file, string $directory = 'uploads'): string
    {
        $supabaseUrl = config('services.supabase.url');
        $supabaseKey = config('services.supabase.service_key');
        $bucket = config('services.supabase.storage_bucket', 'portal-media');

        if ($supabaseUrl && $supabaseKey) {
            $filename = trim($directory, '/').'/'.Str::uuid().'.'.$file->getClientOriginalExtension();
            $endpoint = rtrim($supabaseUrl, '/')."/storage/v1/object/{$bucket}/{$filename}";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$supabaseKey,
                'apikey' => $supabaseKey,
                'x-upsert' => 'true',
            ])->withBody(
                $file->get(),
                $file->getMimeType() ?: 'application/octet-stream'
            )->post($endpoint);

            if ($response->successful()) {
                return rtrim($supabaseUrl, '/')."/storage/v1/object/public/{$bucket}/{$filename}";
            }
        }

        $path = $file->store($directory, 'public');

        return '/storage/'.$path;
    }

    /**
     * Delete a previously stored local public image if applicable.
     */
    public function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (str_starts_with($path, '/storage/')) {
            $relative = Str::after($path, '/storage/');
            Storage::disk('public')->delete($relative);
        }
    }
}
