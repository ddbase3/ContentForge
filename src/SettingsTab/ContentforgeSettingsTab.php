<?php declare(strict_types=1);

namespace Base3\ContentForge\SettingsTab;

use Base3\UiFoundation\Settings\AbstractSettingsTab;

/** ContentForge-owned first-level settings category. */
final class ContentforgeSettingsTab extends AbstractSettingsTab {

	public function getOrder(): int {
		return 105;
	}
}
