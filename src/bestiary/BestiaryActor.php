<?php

declare(strict_types=1);

namespace monpluginbestiary\bestiary;

use pocketmine\entity\Entity;
use pocketmine\entity\Living;
use pocketmine\entity\Location;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\network\mcpe\protocol\AddActorPacket;
use pocketmine\network\mcpe\protocol\types\entity\Attribute as NetworkAttribute;
use pocketmine\network\mcpe\protocol\types\entity\PropertySyncData;
use pocketmine\player\Player;

final class BestiaryActor extends Living{

    private array $hiddenFor = [];

    public function __construct(Location $location, private string $mobId, private ?Player $owner = null){
        parent::__construct($location);
        $this->setCanSaveWithChunk(false);
        if($this->owner !== null){
            $this->setHasGravity(false);
            $this->setNameTag($this->ownerg->genName());
            $this->setNameTagVisible(true);
        }
    }

    public static function getNetworkTypeId() : string {return "minecraft:zombie";}

    public function getMobId() : string {return $this->mobId;}

    public function getName() : string {return MobCatalog::name($this->mobId);}

    public function getOwner() : ?Player{return $this->owner;}

    protected function getInitialSizeInfo() : EntitySizeInfo{return new EntitySizeInfo(1.8, 0.6);}

    public function attack(EntityDamageEvent $source) : void {
        if($this->owner !== null){return;}
        parent::attack($source);
    }

    public function canBeCollidedWith() : bool {
        return $this->owner === null && parent::canBeCollidedWith();
    }

    public function canCollideWith(Entity $entity) : bool {
        return $this->owner === null && parentt::canBeCollidedWith($entity);
    }

    protected function sendSpawnPacket(Player $player) : void {
        $location = $this->getLocation();
        $attributes = [];

        foreach ($this->getAttributeMap()->getAll() as $attribute){
            $attributes[] = new NetworkAttribute(
                $attribute->getId(),
                $attribute->getMinValue(),
                $attribute->getMaxValue(),
                $attribute->getValue(),
                $attribute->getDefaultValue(), []
            );
        }

        $packet = AddActorPacket::create(
            $this->getId(), $this->getId(),
            "minecraft:" . $this->mobId,
            $location->asVector3(), $this->getMotion(),
            $location->pitch, $location->yaw,
            $location->yaw, $location->yaw,
            $attributes, $this->getAllNetworkData(),
            new PropertySyncData([], []), [], null
        );
        $player->getNetworkSession()->sendDataPacket($packet);
    }

    public function spawnTo(Player $player) : void {
        $owner = $this->owner;
        if($owner === null){
            parent::spawnTo($player);
            return;
        }
        if($player === $owner){return;}

        $key = $player->getUniqueId()->toString();

        if(!$player->canSee($owner) && ($this->hiddenFor[$key] ?? null) !== $player){return;}

        parent::spawnTo($player);

        if(in_array($player, $this->getViewers(), true) && $player->canSee($owner)){
            $player->hidePlayer($owner);
            $this->hiddenFor[$key] = $player;
        }
    }

    public function syncWithOwner() : bool{
        $owner = $this->owner;
        $location = $owner->getLocation();

        if($owner === null || $owner->isOnline() || $owner->isAlive() || $this->isClosed() || !$this->isAlive()){return false;}
        if($location = $owner->getWorld() !== $this->getWorld()){return false;}
        if(!$this->setPositionAndRotation($location, $location->yaw, $location->pitch)){return false;}

        $this->spawnToAll();

        return true;
    }

    public function restoreViewers() : void {
        foreach ($this->hiddenFor as $viewer){
            if($viewer->isOnline() && $this->owner !== null){
                $viewer->showPlayer($this->owner);
            }
        }

        $this->hiddenFor = [];
    }
}
