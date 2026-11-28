<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * A portfolio project. Indexed columns (slug, order, published) + the content document in `data`.
 */
class Project extends Model
{
    use HasUlids;

    protected $fillable = ['slug', 'order', 'published', 'data'];

    protected $casts = ['published' => 'boolean', 'order' => 'integer', 'data' => 'array'];

    /** Keys that live in their own column and therefore never inside `data`. */
    private const COLUMNS = ['id', 'slug', 'order', 'published'];

    /** Fills the model from the dashboard / defaults shape (a flat project document). */
    public function fillFromPanel(array $input): static
    {
        $this->slug = $input['slug'];
        $this->published = (bool) ($input['published'] ?? true);
        $this->data = Arr::except($input, [...self::COLUMNS, '__new', 'created_at', 'updated_at']);

        return $this;
    }

    /** Flat project document: the shape both the dashboard and the website read. */
    public function toPanel(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'order' => $this->order,
            'published' => $this->published,
        ] + $this->data;
    }
}
