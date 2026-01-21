<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptimizeResponse
{
    /**
     * Optimize response for better performance
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only process HTML responses
        if (!str_contains($response->headers->get('Content-Type', ''), 'text/html')) {
            return $response;
        }

        $content = $response->getContent();

        // Minify HTML (remove extra whitespace)
        if (app()->environment('production')) {
            $content = $this->minifyHtml($content);
        }

        // Add lazy loading to images
        $content = $this->addLazyLoading($content);

        // Add preload hints
        $content = $this->addPreloadHints($content);

        $response->setContent($content);

        // Add performance headers
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        
        return $response;
    }

    /**
     * Minify HTML by removing unnecessary whitespace
     */
    private function minifyHtml(string $content): string
    {
        // Preserve pre and code tags
        $preBlocks = [];
        $content = preg_replace_callback('/<(pre|code|textarea)[^>]*>.*?<\/\1>/is', function($match) use (&$preBlocks) {
            $placeholder = '<!--PRE_BLOCK_' . count($preBlocks) . '-->';
            $preBlocks[] = $match[0];
            return $placeholder;
        }, $content);

        // Remove HTML comments (except conditional comments)
        $content = preg_replace('/<!--(?!\[if).*?-->/s', '', $content);

        // Remove whitespace between tags
        $content = preg_replace('/>\s+</', '><', $content);

        // Remove extra whitespace
        $content = preg_replace('/\s{2,}/', ' ', $content);

        // Restore pre blocks
        foreach ($preBlocks as $i => $block) {
            $content = str_replace('<!--PRE_BLOCK_' . $i . '-->', $block, $content);
        }

        return trim($content);
    }

    /**
     * Add lazy loading attribute to images
     */
    private function addLazyLoading(string $content): string
    {
        // Add loading="lazy" to img tags that don't have it
        $content = preg_replace(
            '/<img(?![^>]*loading=)([^>]*)>/i',
            '<img loading="lazy"$1>',
            $content
        );

        // Add decoding="async" for better performance
        $content = preg_replace(
            '/<img(?![^>]*decoding=)([^>]*)>/i',
            '<img decoding="async"$1>',
            $content
        );

        return $content;
    }

    /**
     * Add preload hints for critical resources
     */
    private function addPreloadHints(string $content): string
    {
        // Already handled by Vite, but we can add DNS prefetch
        $dnsPrefetch = '
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>';

        // Insert after <head>
        $content = preg_replace(
            '/<head>/i',
            '<head>' . $dnsPrefetch,
            $content,
            1
        );

        return $content;
    }
}
