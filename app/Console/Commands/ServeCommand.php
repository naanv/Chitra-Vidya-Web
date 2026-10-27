<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ServeCommand as BaseServeCommand;

class ServeCommand extends BaseServeCommand
{
    /**
     * Get the full server command.
     *
     * @return array
     */
    protected function serverCommand()
    {
        $command = parent::serverCommand();

        // Inject 64MB upload & post size directives directly into the PHP built-in web server
        array_splice($command, 1, 0, [
            '-d', 'upload_max_filesize=64M',
            '-d', 'post_max_size=64M',
            '-d', 'memory_limit=256M',
        ]);

        return $command;
    }
}
