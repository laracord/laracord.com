<?php

namespace App\Markdown;

use League\CommonMark\Environment\EnvironmentBuilderInterface;
use League\CommonMark\Extension\CommonMark\Node\Block\BlockQuote;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\ExtensionInterface;
use Phiki\Adapters\CommonMark\CodeBlockRenderer as PhikiRenderer;
use Phiki\Phiki;
use Phiki\Theme\Theme;

class DocsExtension implements ExtensionInterface
{
    /**
     * Register the documentation components.
     */
    public function register(EnvironmentBuilderInterface $environment): void
    {
        $highlighter = new PhikiRenderer(Theme::GithubDark, app(Phiki::class));

        $environment
            ->addRenderer(BlockQuote::class, new CalloutRenderer, 10)
            ->addRenderer(FencedCode::class, new CodeBlockRenderer($highlighter), 10);
    }
}
