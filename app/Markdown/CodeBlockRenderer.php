<?php

namespace App\Markdown;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

class CodeBlockRenderer implements NodeRendererInterface
{
    /**
     * Create a new renderer instance.
     */
    public function __construct(protected NodeRendererInterface $highlighter)
    {
        //
    }

    /**
     * Render the code block with its title.
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        FencedCode::assertInstanceOf($node);

        $title = Str::match('/title=(\S+)/', $node->getInfo() ?? '');

        $node->setInfo(Str::before($node->getInfo() ?? '', ' title='));

        return view('components.docs.code', [
            'title' => $title,
            'slot' => new HtmlString($this->highlighter->render($node, $childRenderer)),
        ])->render();
    }
}
