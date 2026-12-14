<?php

namespace App\Models\Concerns;

use App\Support\MediaUrl;
use Illuminate\Support\Str;

trait HasSeoMetadata
{
    public function seoTitle(string $fallbackTitle, string $siteName = 'OmTravel'): string
    {
        if (is_string($this->meta_title) && trim($this->meta_title) !== '') {
            return trim($this->meta_title);
        }

        return $fallbackTitle.' — '.$siteName;
    }

    public function seoDescription(?string $fallbackDescription = null): string
    {
        if (is_string($this->meta_description) && trim($this->meta_description) !== '') {
            return trim($this->meta_description);
        }

        return Str::limit(strip_tags((string) $fallbackDescription), 160);
    }

    public function seoKeywords(): ?string
    {
        if (is_string($this->meta_keywords) && trim($this->meta_keywords) !== '') {
            return trim($this->meta_keywords);
        }

        return null;
    }

    public function seoRobots(): string
    {
        if (is_string($this->robots) && trim($this->robots) !== '') {
            return trim($this->robots);
        }

        return 'index, follow';
    }

    public function seoOgImageUrl(string $fallback = '/images/himachal/spiti.jpg'): string
    {
        if (is_string($this->og_image) && trim($this->og_image) !== '') {
            return MediaUrl::resolve($this->og_image, $fallback);
        }

        if (method_exists($this, 'imageUrl')) {
            return $this->imageUrl();
        }

        return $fallback;
    }
}
