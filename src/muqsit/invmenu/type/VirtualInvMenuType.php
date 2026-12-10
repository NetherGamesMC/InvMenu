<?php

declare(strict_types=1);

namespace muqsit\invmenu\type;

use muqsit\invmenu\inventory\InvMenuInventory;
use muqsit\invmenu\InvMenu;
use muqsit\invmenu\type\graphic\InvMenuGraphic;
use muqsit\invmenu\type\graphic\VirtualInvMenuGraphic;
use pocketmine\inventory\Inventory;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\player\Player;
use function method_exists;

final class VirtualInvMenuType implements InvMenuType{

	public function __construct(
		readonly public int $size,
		readonly private ?InvMenuType $legacy = null
	){}

	public function createGraphic(InvMenu $menu, Player $player) : ?InvMenuGraphic{
		$network = $player->getNetworkSession();
		// @phpstan-ignore function.alreadyNarrowedType
		if($this->legacy !== null && method_exists($network, "getProtocolId") && $network->getProtocolId() < ProtocolInfo::PROTOCOL_1_26_70){
			return $this->legacy->createGraphic($menu, $player);
		}
		return new VirtualInvMenuGraphic($menu->getName() ?? "Inventory", $this->size);
	}

	public function createInventory() : Inventory{
		return new InvMenuInventory($this->size);
	}
}