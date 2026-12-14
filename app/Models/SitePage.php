<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    protected $fillable = [
        'key',
        'content_en',
        'content_sq',
    ];

    public function getRouteKeyName(): string
    {
        return 'key';
    }

    /**
     * Falls back to English when a page has no Albanian text yet, so the
     * storefront never shows a blank page for an Albanian-locale visitor.
     */
    public function contentForCurrentLocale(): string
    {
        if (app()->getLocale() === 'sq' && filled($this->content_sq)) {
            return $this->content_sq;
        }

        return $this->content_en;
    }
}
