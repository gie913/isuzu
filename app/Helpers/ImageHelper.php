<?php

namespace App\Helpers;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ImageHelper
{
    /**
     * Render an image wrapped in a GLightbox link.
     *
     * @param string|null $url Image source URL or path
     * @param int|string|null $width Image display width (number for px, or string like '100%')
     * @param int|string|null $height Image display height (number for px, or string)
     * @param array $options Additional options:
     *                       - 'alt': Image alt text (default: 'Image')
     *                       - 'class': Additional CSS class on <img>
     *                       - 'wrapper_class': Additional CSS class on <a>
     *                       - 'gallery': Gallery group name for glightbox (data-gallery)
     *                       - 'title': Lightbox slide title / caption
     *                       - 'description': Lightbox slide description
     *                       - 'fit': CSS object-fit ('cover', 'contain', etc., default 'cover')
     *                       - 'radius': Border radius style (default '6px')
     *                       - 'border': Border style (default '1px solid var(--border, #e2e8f0)')
     * @return HtmlString
     */
    public static function show(
        ?string $url,
        int|string|null $width = 80,
        int|string|null $height = 80,
        array $options = []
    ): HtmlString {
        if (empty($url)) {
            return new HtmlString('');
        }

        // Format source full URL if relative
        $fullUrl = Str::startsWith($url, ['http://', 'https://', '//']) ? $url : asset($url);
        $escapedFullUrl = e($fullUrl);

        // Normalize width and height
        $wCss = is_numeric($width) ? "{$width}px" : ($width ?: 'auto');
        $hCss = is_numeric($height) ? "{$height}px" : ($height ?: 'auto');

        $alt = e($options['alt'] ?? 'Image');
        $title = isset($options['title']) ? e($options['title']) : $alt;
        $description = isset($options['description']) ? e($options['description']) : '';
        $gallery = isset($options['gallery']) ? e($options['gallery']) : '';
        $wrapperClass = 'glightbox' . (!empty($options['wrapper_class']) ? ' ' . e($options['wrapper_class']) : '');
        $imgClass = !empty($options['class']) ? e($options['class']) : '';
        $fit = e($options['fit'] ?? 'cover');
        $radius = e($options['radius'] ?? '6px');
        $border = e($options['border'] ?? '1px solid var(--border, #e2e8f0)');

        $dataGalleryAttr = $gallery !== '' ? " data-gallery=\"{$gallery}\"" : '';
        $dataTitleAttr = $title !== '' ? " data-title=\"{$title}\"" : '';
        $dataDescAttr = $description !== '' ? " data-description=\"{$description}\"" : '';
        $imgClassAttr = $imgClass !== '' ? " class=\"{$imgClass}\"" : '';

        $html = <<<HTML
<a href="{$escapedFullUrl}" class="{$wrapperClass}"{$dataGalleryAttr}{$dataTitleAttr}{$dataDescAttr} style="display:inline-block; line-height:0; text-decoration:none;">
    <img src="{$escapedFullUrl}" alt="{$alt}"{$imgClassAttr} style="width:{$wCss}; height:{$hCss}; object-fit:{$fit}; border-radius:{$radius}; border:{$border}; cursor:pointer; vertical-align:middle;">
</a>
HTML;

        return new HtmlString($html);
    }
}
