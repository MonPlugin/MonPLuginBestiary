<?php

declare(strict_types=1);
namespace monpluginbestiary\bestiary;

final class MobCatalog{
    private const MOBS = [
        "allay" => "Allay",
        "armadillo" => "Tatou",
        "axolotl" => "Axolotl",
        "bat" => "Chauve-souris",
        "bee" => "Abeille",
        "blaze" => "Blaze",
        "bogged" => "Squelette des marais",
        "breeze" => "Breeze",
        "camel" => "Dromadaire",
        "camel_husk" => "Dromadaire momifié",
        "cat" => "Chat",
        "cave_spider" => "Araignée venimeuse",
        "chicken" => "Poule",
        "cod" => "Morue",
        "copper_golem" => "Golem de cuivre",
        "cow" => "Vache",
        "creaking" => "Grinceur",
        "creeper" => "Creeper",
        "dolphin" => "Dauphin",
        "donkey" => "Âne",
        "drowned" => "Noyé",
        "elder_guardian" => "Grand gardien",
        "ender_dragon" => "Ender Dragon",
        "enderman" => "Enderman",
        "endermite" => "Endermite",
        "evocation_illager" => "Évocateur",
        "fox" => "Renard",
        "frog" => "Grenouille",
        "frostbite" => "Frostbite",
        "ghast" => "Ghast",
        "glow_squid" => "Poulpe lumineux",
        "goat" => "Chèvre",
        "guardian" => "Gardien",
        "happy_ghast" => "Ghast heureux",
        "hoglin" => "Hoglin",
        "horse" => "Cheval",
        "husk" => "Zombie momifié",
        "iron_golem" => "Golem de fer",

        "llama" => "Lama",
        "magma_cube" => "Cube de magma",
        "mooshroom" => "Champimeuh",
        "mule" => "Mule",
        "nautilus" => "Nautile",
        "ocelot" => "Ocelot",
        "panda" => "Panda",
        "parched" => "Parched",
        "parrot" => "Perroquet",
        "phantom" => "Phantom",
        "pig" => "Cochon",
        "piglin" => "Piglin",
        "piglin_brute" => "Piglin brute",
        "pillager" => "Pillard",
        "polar_bear" => "Ours polaire",
        "pufferfish" => "Poisson-globe",
        "rabbit" => "Lapin",
        "ravager" => "Ravageur",
        "salmon" => "Saumon",
        "sheep" => "Mouton",
        "shulker" => "Shulker",
        "silverfish" => "Poisson d'argent",
        "skeleton" => "Squelette",
        "skeleton_horse" => "Cheval-squelette",
        "slime" => "Slime",
        "sniffer" => "Renifleur",
        "snow_golem" => "Golem de neige",
        "spider" => "Araignée",
        "squid" => "Poulpe",
        "stray" => "Vagabond",
        "strider" => "Arpenteur",
        "sulfur_cube" => "Cube de soufre",
        "tadpole" => "Têtard",
        "trader_llama" => "Lama du marchand",
        "tropicalfish" => "Poisson tropical",
        "turtle" => "Tortue",
        "vex" => "Vex",
        "villager_v2" => "Villageois",
        "vindicator" => "Vindicateur",
        "wandering_trader" => "Marchand ambulant",
        "warden" => "Warden",
        "witch" => "Sorcière",
        "wither" => "Wither",
        "wither_skeleton" => "Wither squelette",
        "wolf" => "Loup",
        "zoglin" => "Zoglin",
        "zombie" => "Zombie",
        "zombie_horse" => "Cheval-zombie",
        "zombie_nautilus" => "Nautile zombie",
        "zombie_pigman" => "Piglin zombifié",
        "zombie_villager_v2" => "Villageois zombie"
    ];

    public static function all() : array {return self::MOBS;}

    public static function exists(string $id) : bool {return isset(self::MOBS[$id]);}

    public static function name(string $id) : string {return self::MOBS[$id] ?? $id;}


    public static function fromNetwork(string $type) : string{
        if(str_starts_with($type, "minecraft:")){
            $type = substr($type, 10);
        }
        if($type === "villager"){
            return "villager_v2";
        }
        elseif($type === "zombie_villager"){
            return "zombie_villager_v2";
        }
        return $type;
    }
}

