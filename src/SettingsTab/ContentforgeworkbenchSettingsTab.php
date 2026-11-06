<?php declare(strict_types=1);

namespace ContentForge\SettingsTab;

use UiFoundation\Settings\AbstractAdministrationSettingsTab;

/** Discoverable navigation entry; display operations authorize independently. */
final class ContentforgeworkbenchSettingsTab extends AbstractAdministrationSettingsTab {

	public function getParentTabName(): ?string {
		return 'contentforgesettingstab';
	}

	public function getDisplayName(): ?string {
		return 'contentforgeworkbenchdisplay';
	}

	public function getOrder(): int {
		return 115;
	}
}
