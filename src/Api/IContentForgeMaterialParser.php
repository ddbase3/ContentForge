<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of ContentForge for BASE3 Framework.
 *
 * ContentForge provides a generic human-in-the-loop artifact production
 * architecture with workflow steps, review decisions and export targets.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 **********************************************************************/

namespace Base3\ContentForge\Api;

use Base3\CoreFoundation\Api\IBase;
use Base3\ContentForge\Model\ContentForgeArtifactRevision;
use Base3\ContentForge\Model\ContentForgeMaterial;
use Base3\ContentForge\Model\ContentForgeWorkflowContext;

interface IContentForgeMaterialParser extends IBase {
	public function supports(ContentForgeMaterial $material): bool;
	/** @return ContentForgeArtifactRevision[] */
	public function parse(ContentForgeMaterial $material, ContentForgeWorkflowContext $context): array;
}
