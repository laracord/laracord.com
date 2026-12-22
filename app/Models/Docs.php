<?php

namespace App\Models;

use App\Markdown\DocsExtension;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;
use Orbit\Concerns\Orbital;

class Docs extends Model
{
    use Orbital;

    /**
     * The guarded attributes.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The model schema.
     *
     * @return void
     */
    public static function schema(Blueprint $table)
    {
        $table->string('slug');
        $table->string('version')->default('3.x');
        $table->string('title');
        $table->string('description')->nullable();
        $table->string('group')->nullable();
        $table->integer('priority')->default(1);
        $table->longText('content');
    }

    /**
     * Retrieve the documentation URL.
     */
    public function getUrlAttribute(): string
    {
        return route('docs.show', [
            'version' => $this->version,
            'page' => $this->slug,
        ]);
    }

    /**
     * Retrieve the content as HTML.
     */
    public function getHtmlAttribute(): string
    {
        return Str::markdown($this->content, [
            'html_input' => 'strip',
            'heading_permalink' => [
                'html_class' => 'heading-permalink',
                'insert' => 'before',
                'symbol' => '#',
            ],
            'table' => [
                'wrap' => [
                    'enabled' => true,
                    'attributes' => ['class' => 'table-wrapper'],
                ],
            ],
        ], [
            new HeadingPermalinkExtension,
            new DocsExtension,
        ]);
    }

    /**
     * Get the key name for the model.
     *
     * @return string
     */
    public function getKeyName()
    {
        return 'slug';
    }

    /**
     * Get the increment value for the model.
     *
     * @return bool
     */
    public function getIncrementing()
    {
        return false;
    }
}
