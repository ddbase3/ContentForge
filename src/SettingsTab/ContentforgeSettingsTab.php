<?php declare(strict_types=1);

namespace ContentForge\SettingsTab;

use UiFoundation\Settings\AbstractSettingsTab;

/** ContentForge-owned first-level settings category. */
final class ContentforgeSettingsTab extends AbstractSettingsTab {

	public function getOrder(): int {
		return 105;
	}
}
