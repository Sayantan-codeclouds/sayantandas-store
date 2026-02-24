<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'embed_src',
        'description',
        'published',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'published' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Return safe embed HTML for the stored embed_src column.
     * - If it's a Vimeo URL (with or without querystring) it converts to player.vimeo.com iframe.
     * - If it's an iframe HTML, it extracts the src and allows it only if it's a vimeo host.
     * - Otherwise returns empty string.
     */
    public function getEmbedHtmlAttribute()
    {
        $src = $this->embed_src ?? '';

        // 1) If the column is a plain URL
        if (filter_var($src, FILTER_VALIDATE_URL)) {
            // extract numeric video id from path or query (vimeo id)
            $path = parse_url($src, PHP_URL_PATH) ?: '';
            preg_match('/(\d{6,})/', $path, $m); // vimeo ids are numeric (6+ digits)
            if (empty($m)) {
                // fallback: try to find numbers anywhere
                preg_match('/(\d{6,})/', $src, $m);
            }
            if (!empty($m[1])) {
                $id = $m[1];
                $iframeSrc = 'https://player.vimeo.com/video/' . e($id);
                return '<iframe src="' . $iframeSrc . '" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="width:100%;height:220px;border-radius:8px"></iframe>';
            }
        }

        // 2) If the column contains an iframe already, extract src and allow only vimeo hosts
        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\'][^>]*><\/iframe>/i', $src, $m)) {
            $iframeSrc = $m[1];
            $host = parse_url($iframeSrc, PHP_URL_HOST) ?? '';
            if (str_contains($host, 'vimeo.com') || str_contains($host, 'player.vimeo.com')) {
                // sanitize the src attribute and output a clean iframe
                $safeSrc = e($iframeSrc);
                return '<iframe src="' . $safeSrc . '" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="width:100%;height:220px;border-radius:8px"></iframe>';
            }
        }

        // 3) Nothing safe found
        return '';
    }
}
