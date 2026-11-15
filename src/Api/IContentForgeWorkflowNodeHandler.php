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
use Base3\ContentForge\Model\ContentForgeStepResult;
use Base3\ContentForge\Model\ContentForgeWorkflowContext;
use Base3\ContentForge\Model\ContentForgeWorkflowNode;

interface IContentForgeWorkflowNodeHandler extends IBase {
	public function handle(ContentForgeWorkflowContext $context, ContentForgeWorkflowNode $node): ContentForgeStepResult;
}
