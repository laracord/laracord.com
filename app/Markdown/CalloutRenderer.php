<?php

namespace App\Markdown;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use League\CommonMark\Extension\CommonMark\Node\Block\BlockQuote;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;

class CalloutRenderer implements NodeRendererInterface
{
    /**
     * Render the block quote, or a callout if it starts with a type such as [!NOTE].
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        BlockQuote::assertInstanceOf($node);

        $contents = $childRenderer->renderNodes($node->children());

        $type = Str::match('/^<p>\[!(NOTE|TIP|WARNING)\]/', $contents);

        if (! $type) {
            return new HtmlElement('blockquote', $node->data->get('attributes'), $contents);
        }

        $contents = Str::replaceMatches('/^<p>\[!\w+\]\s*(<\/p>\s*)?/', fn (array $matches) => isset($matches[1]) ? '' : '<p>', $contents);

        return view('components.docs.callout', [
            'type' => Str::lower($type),
            'slot' => new HtmlString($contents),
        ])->render();
    }
}
