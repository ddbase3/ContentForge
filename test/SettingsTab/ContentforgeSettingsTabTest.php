<?php declare(strict_types=1);

namespace ContentForge\Test\SettingsTab;

use Base3\Translation\Api\ITranslation;
use ContentForge\SettingsTab\ContentforgeSettingsTab;
use ContentForge\SettingsTab\ContentforgeworkbenchSettingsTab;
use PHPUnit\Framework\TestCase;

final class ContentforgeSettingsTabTest extends TestCase {

	public function testContentForgeHasAnIndependentMainTabWithItsExistingWorkbench(): void {
		$main = new ContentforgeSettingsTab($this->createStub(ITranslation::class));
		$workbench = new ContentforgeworkbenchSettingsTab(
			$this->createStub(ITranslation::class),
			$this->createStub(\Base3\Authorization\Api\IAuthorizationService::class)
		);
		self::assertSame('contentforgesettingstab', $main::getName());
		self::assertNull($main->getParentTabName());
		self::assertNull($main->getDisplayName());
		self::assertSame('contentforgesettingstab', $workbench->getParentTabName());
		self::assertSame('contentforgeworkbenchdisplay', $workbench->getDisplayName());
	}
}
