<?php

namespace LaravElementor\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Uploaded images, stored as WordPress attachments so Elementor can use them.
 */
class Library
{
    /** Accepted types by the file's content. The stored extension comes from here, never from the upload's name. */
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        'image/avif' => 'avif',
    ];

    /** Returns the attachment's id. SVG is not accepted: it can carry scripts. */
    public function store(UploadedFile $file, int $parent = 0): int
    {
        Validator::make(['file' => $file], [
            'file' => ['required', 'file', 'mimetypes:'.implode(',', array_keys(self::TYPES)), 'max:'.config('elementor.upload_max_kb')],
        ])->validate();

        $mime = $file->getMimeType();
        $info = @getimagesize($file->getRealPath());

        // Also guards the resizing below against running out of memory.
        if (! $info || $info[0] * $info[1] > 40_000_000) {
            throw new RuntimeException('The file is not a readable image, or is larger than 40 megapixels.');
        }

        $uploads = wp_upload_dir();
        $title = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $base = Str::limit(Str::slug($title) ?: 'image', 80, '');
        $name = $base.'.'.self::TYPES[$mime];

        for ($i = 1; file_exists("{$uploads['path']}/{$name}"); $i++) {
            $name = "{$base}-{$i}.".self::TYPES[$mime];
        }

        $file->move($uploads['path'], $name);
        $path = "{$uploads['path']}/{$name}";
        $relative = _wp_relative_upload_path($path);

        $id = wp_insert_post(wp_slash([
            'post_type' => 'attachment',
            'post_status' => 'inherit',
            'post_parent' => $parent,
            'post_mime_type' => $mime,
            'post_title' => sanitize_text_field($title),
            'post_name' => $base,
            'guid' => "{$uploads['url']}/{$name}",
        ]));

        update_post_meta($id, '_wp_attached_file', wp_slash($relative));
        wp_update_attachment_metadata($id, [
            'width' => $info[0],
            'height' => $info[1],
            'file' => $relative,
            'filesize' => filesize($path),
            'sizes' => $this->resize($path, $mime),
            'image_meta' => [],
        ]);

        return $id;
    }

    public function delete(int $id): bool
    {
        $post = get_post($id);

        if (! $post || $post->post_type !== 'attachment') {
            return false;
        }

        $path = get_attached_file($id);

        if ($path) {
            $sizes = (wp_get_attachment_metadata($id)['sizes'] ?? []);

            foreach (array_merge([basename($path)], array_column($sizes, 'file')) as $name) {
                @unlink(dirname($path).'/'.basename($name));
            }
        }

        return (bool) wp_delete_post($id, true);
    }

    /** Smaller copies, as WordPress makes them. Needs the gd extension; without it only the original is used. */
    private function resize(string $path, string $mime): array
    {
        $type = self::TYPES[$mime];
        $load = 'imagecreatefrom'.($type === 'jpg' ? 'jpeg' : $type);
        $save = 'image'.($type === 'jpg' ? 'jpeg' : $type);

        // A resized GIF would lose its animation.
        if ($type === 'gif' || ! function_exists($load) || ! ($source = @$load($path))) {
            return [];
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $sizes = [];

        foreach (wp_get_registered_image_subsizes() as $name => $size) {
            $crop = (bool) $size['crop'];

            if ($crop) {
                $w = min($size['width'], $width);
                $h = min($size['height'], $height);
                $scale = max($w / $width, $h / $height);
                [$sw, $sh] = [(int) round($w / $scale), (int) round($h / $scale)];
            } else {
                [$w, $h] = wp_constrain_dimensions($width, $height, $size['width'], $size['height']);
                [$sw, $sh] = [$width, $height];
            }

            if ($w >= $width && $h >= $height) {
                continue;
            }

            $target = imagecreatetruecolor($w, $h);
            imagealphablending($target, false);
            imagesavealpha($target, true);
            imagecopyresampled($target, $source, 0, 0, intdiv($width - $sw, 2), intdiv($height - $sh, 2), $w, $h, $sw, $sh);

            $file = pathinfo($path, PATHINFO_FILENAME)."-{$w}x{$h}.{$type}";

            if ($save($target, dirname($path).'/'.$file)) {
                $sizes[$name] = ['file' => $file, 'width' => $w, 'height' => $h, 'mime-type' => $mime];
            }
        }

        return $sizes;
    }
}
