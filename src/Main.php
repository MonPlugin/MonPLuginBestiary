<?php

declare(strict_types=1);

namespace monpluginbestiary;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\plugin\PluginBase;

final class Main extends PluginBase{
    protected function onEnable() : void{
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{
        return false;
    }

    protected function onDisable() : void{
    }
}
