<?php declare(strict_types=1);

namespace Base3\ContentForge\Test\SettingsTab;

use Base3\CoreFoundation\Translation\Api\ITranslation;
use Base3\ContentForge\SettingsTab\ContentforgeSettingsTab;
use Base3\ContentForge\SettingsTab\ContentforgeworkbenchSettingsTab;
use PHPUnit\Framework\TestCase;

final class ContentforgeSettingsTabTest extends TestCase {

	public function testContentForgeHasAnIndependentMainTabWithItsExistingWorkbench(): void {
		$main = new ContentforgeSettingsTab($this->createStub(ITranslation::class));
		$workbench = new ContentforgeworkbenchSettingsTab(
			$this->createStub(ITranslation::class),
			$this->createStub(\Base3\CoreFoundation\Authorization\Api\IAuthorizationService::class)
		);
		self::assertSame('contentforgesettingstab', $main::getName());
		self::assertNull($main->getParentTabName());
		self::assertNull($main->getDisplayName());
		self::assertSame('contentforgesettingstab', $workbench->getParentTabName());
		self::assertSame('contentforgeworkbenchdisplay', $workbench->getDisplayName());
	}
}
