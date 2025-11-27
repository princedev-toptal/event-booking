<?php

namespace App\Services;

use Illuminate\Support\Arr;
use RuntimeException;

class CloudinarySignatureService
{
    public function generate(array $options = []): array
    {
        $apiKey = config('services.cloudinary.key');
        $apiSecret = config('services.cloudinary.secret');
        $cloud = config('services.cloudinary.cloud');

        if (! $apiKey || ! $apiSecret || ! $cloud) {
            throw new RuntimeException('Cloudinary credentials are not configured.');
        }

        $timestamp = time();

        $payload = array_filter([
            'folder' => Arr::get($options, 'folder'),
            'public_id' => Arr::get($options, 'public_id'),
            'timestamp' => $timestamp,
            'overwrite' => Arr::get($options, 'overwrite', true) ? 'true' : 'false',
        ], fn ($value) => ! is_null($value));

        ksort($payload);

        $signatureBase = collect($payload)
            ->map(fn ($value, $key) => "{$key}={$value}")
            ->implode('&');

        $signature = sha1($signatureBase . $apiSecret);

        return [
            'cloud_name' => $cloud,
            'api_key' => $apiKey,
            'signature' => $signature,
            'timestamp' => $timestamp,
            'upload_preset' => config('services.cloudinary.upload_preset'),
            'params' => $payload,
        ];
    }
}

