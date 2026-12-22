<?php

namespace LaravElementor\Documents;

use Elementor\Plugin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use LaravElementor\Bootstrap\Loader;
use LaravElementor\Support\Access;
use LaravElementor\Support\Warnings;
use RuntimeException;
use Throwable;

/**
 * Elementor documents attached to Eloquent models.
 */
class DocumentStore
{
    public function postId(Model $model): ?int
    {
        $id = $this->table()
            ->where('documentable_type', $model->getMorphClass())
            ->where('documentable_id', (string) $model->getKey())
            ->value('post_id');

        return $id === null ? null : (int) $id;
    }

    /** The model's document, creating an empty one if it has none. */
    public function ensure(Model $model): int
    {
        if (! $model->exists) {
            throw new RuntimeException('Save the model before attaching Elementor content to it.');
        }

        Loader::boot();

        return $this->postId($model) ?? DB::connection(config('elementor.connection'))->transaction(fn () => $this->create($model));
    }

    /** The model a document belongs to, if it still exists. */
    public function model(int $postId): ?Model
    {
        $link = $this->table()->where('post_id', $postId)->first();

        if (! $link) {
            return null;
        }

        $class = Relation::getMorphedModel($link->documentable_type) ?? $link->documentable_type;

        return class_exists($class) ? $class::find($link->documentable_id) : null;
    }

    /**
     * Saves through Elementor's own Document::save().
     *
     * @param  array<int, array<string, mixed>>  $elements
     */
    public function save(Model $model, array $elements): int
    {
        if (! $model->exists) {
            throw new RuntimeException('Save the model before attaching Elementor content to it.');
        }

        Loader::boot();

        try {
            return DB::connection(config('elementor.connection'))->transaction(function () use ($model, $elements) {
                $id = $this->postId($model) ?? $this->create($model);

                $saved = Warnings::logged(fn () => Access::trusted(
                    fn () => Plugin::$instance->documents->get($id, false)->save(['elements' => $elements])
                ));

                if (! $saved) {
                    throw new RuntimeException("Elementor refused to save document {$id}.");
                }

                return $id;
            });
        } catch (Throwable $e) {
            // The transaction rolled back; drop what was cached from inside it.
            laravelementor_flush_cache();

            throw $e;
        }
    }

    /** @return array<int, array<string, mixed>> */
    public function elements(Model $model): array
    {
        $id = $this->postId($model);

        if ($id === null) {
            return [];
        }

        Loader::boot();

        return Warnings::logged(fn () => Plugin::$instance->documents->get($id, false)->get_elements_data());
    }

    public function delete(Model $model): void
    {
        $id = $this->postId($model);

        if ($id === null) {
            return;
        }

        Loader::boot();
        wp_delete_post($id, true);
        $this->table()->where('post_id', $id)->delete();
    }

    private function create(Model $model): int
    {
        $id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            // Shown in the editor's title bar.
            'post_title' => wp_slash((string) ($model->getAttribute('title') ?? $model->getAttribute('name')
                ?? class_basename($model).' '.$model->getKey())),
            'meta_input' => ['_elementor_edit_mode' => 'builder', '_elementor_template_type' => 'wp-page'],
        ]);

        $this->table()->insert([
            'post_id' => $id,
            'documentable_type' => $model->getMorphClass(),
            'documentable_id' => (string) $model->getKey(),
        ]);

        return $id;
    }

    private function table()
    {
        return DB::connection(config('elementor.connection'))->table('el_documents');
    }
}
