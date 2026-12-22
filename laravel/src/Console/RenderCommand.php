<?php

namespace LaravElementor\Console;

use Illuminate\Console\Command;
use LaravElementor\Documents\Renderer;

class RenderCommand extends Command
{
    protected $signature = 'elementor:render {file : JSON file with Elementor elements} {--out= : Write a HTML page here}';

    protected $description = 'Render Elementor JSON to HTML';

    public function handle(Renderer $renderer): int
    {
        $elements = json_decode((string) file_get_contents($this->argument('file')), true, flags: JSON_THROW_ON_ERROR);

        try {
            $page = $renderer->render($elements);
        } catch (\Throwable $e) {
            $this->line('BOOT-FAIL '.get_class($e).': '.$e->getMessage());
            $this->line('at '.$e->getFile().':'.$e->getLine());

            return self::FAILURE;
        }

        $html = "<!doctype html>\n<html>\n<head>\n<meta charset=\"utf-8\">\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n"
            ."{$page['head']}</head>\n<body class=\"".e(implode(' ', $page['classes']))."\">\n{$page['body']}\n{$page['footer']}</body>\n</html>\n";

        if ($out = $this->option('out')) {
            file_put_contents($out, $html);
            $this->info('Wrote '.strlen($html)." bytes to {$out}");
        } else {
            $this->line($html);
        }

        return self::SUCCESS;
    }
}
