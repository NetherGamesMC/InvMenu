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

final class VirtualInvMenuType implements InvMenuType{

	public function __construct(
		readonly public int $size,
		// virtual containers are only understood by clients on v26.70 or newer
		readonly private ?InvMenuType $legacy = null
	){}

	public function createGraphic(InvMenu $menu, Player $player) : ?InvMenuGraphic{
		if($this->legacy !== null && $player->getNetworkSession()->getProtocolId() < ProtocolInfo::PROTOCOL_1_26_70){
			return $this->legacy->createGraphic($menu, $player);
		}
		return new VirtualInvMenuGraphic($menu->getName() ?? "Inventory", $this->size);
	}

	public function createInventory() : Inventory{
		return new InvMenuInventory($this->size);
	}
}