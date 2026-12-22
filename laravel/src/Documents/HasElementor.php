<?php

namespace LaravElementor\Documents;

/**
 * Add to any Eloquent model that has page builder content.
 */
trait HasElementor
{
    public static function bootHasElementor(): void
    {
        static::deleted(function ($model) {
            // A soft-deleted model keeps its content.
            if (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting()) {
                app(DocumentStore::class)->delete($model);
            }
        });
    }

    /** @param  array<int, array<string, mixed>>  $elements */
    public function saveElementor(array $elements): void
    {
        app(DocumentStore::class)->save($this, $elements);
    }

    /** @return array<int, array<string, mixed>> */
    public function elementorElements(): array
    {
        return app(DocumentStore::class)->elements($this);
    }
}
