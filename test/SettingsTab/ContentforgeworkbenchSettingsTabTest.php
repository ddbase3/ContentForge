<?php declare(strict_types=1);

namespace Base3\ContentForge\Test\SettingsTab;

use Base3\ContentForge\SettingsTab\ContentforgeworkbenchSettingsTab;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class ContentforgeworkbenchSettingsTabTest extends TestCase {

	public function testDiscoverableSettingsTabOwnsItsFeatureAndParent(): void {
		$tab = (new ReflectionClass(ContentforgeworkbenchSettingsTab::class))->newInstanceWithoutConstructor();
		self::assertSame('contentforgeworkbenchsettingstab', ContentforgeworkbenchSettingsTab::getName());
		self::assertSame('contentforgesettingstab', $tab->getParentTabName());
		self::assertSame('contentforgeworkbenchdisplay', $tab->getDisplayName());
		self::assertSame(115, $tab->getOrder());
		self::assertSame(['group' => 'development'], $tab->getDefaultAudience());
		self::assertSame(ContentforgeworkbenchSettingsTab::getName(), $tab->getPermissions()[0]->permission);
	}
}
