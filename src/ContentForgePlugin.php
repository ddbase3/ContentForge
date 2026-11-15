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

namespace Base3\ContentForge;

use Base3\CoreFoundation\Api\IClassMap;
use Base3\CoreFoundation\Api\IContainer;
use Base3\CoreFoundation\Api\IPlugin;
use Base3\CoreFoundation\Api\IRequest;
use Base3\CoreFoundation\Configuration\Api\IConfiguration;
use Base3\CoreFoundation\LinkTarget\Api\ILinkTargetService;
use Base3\CoreFoundation\Logger\Api\ILogger;
use Base3\CoreFoundation\Settings\Api\ISettingsStore;
use Base3\CoreFoundation\Translation\Api\ITranslation;
use Base3\ContentForge\Api\IContentForgeAiService;
use Base3\ContentForge\Api\IContentForgeArtifactRendererRegistry;
use Base3\ContentForge\Api\IContentForgeArtifactService;
use Base3\ContentForge\Api\IContentForgeCapabilityService;
use Base3\ContentForge\Api\IContentForgeConfigService;
use Base3\ContentForge\Api\IContentForgeDecisionService;
use Base3\ContentForge\Api\IContentForgeExportService;
use Base3\ContentForge\Api\IContentForgeExportTargetRegistry;
use Base3\ContentForge\Api\IContentForgeExporterRegistry;
use Base3\ContentForge\Api\IContentForgeJsonStorageService;
use Base3\ContentForge\Api\IContentForgeMaterialIntakeService;
use Base3\ContentForge\Api\IContentForgeMaterialParserRegistry;
use Base3\ContentForge\Api\IContentForgeProjectService;
use Base3\ContentForge\Api\IContentForgeProposalService;
use Base3\ContentForge\Api\IContentForgeSectionTemplateRegistry;
use Base3\ContentForge\Api\IContentForgeWorkflowDefinitionService;
use Base3\ContentForge\Api\IContentForgeWorkflowNodeHandlerRegistry;
use Base3\ContentForge\Api\IContentForgeWorkflowRunnerService;
use Base3\ContentForge\AiProvider\ContentForgeDummyAiProvider;
use Base3\ContentForge\AiProvider\ContentForgeMistralChatAiProvider;
use Base3\ContentForge\Exporter\ContentForgeDocxDocumentExporter;
use Base3\ContentForge\Exporter\ContentForgeHtmlPackageExporter;
use Base3\ContentForge\Exporter\ContentForgePdfDocumentExporter;
use Base3\ContentForge\Exporter\ContentForgePptxPresentationExporter;
use Base3\ContentForge\Exporter\ContentForgeScorm12Exporter;
use Base3\ContentForge\ExportTarget\ContentForgeDownloadExportTarget;
use Base3\ContentForge\ExportTarget\ContentForgeFileStorageExportTarget;
use Base3\ContentForge\Parser\ContentForgePlainTextParser;
use Base3\ContentForge\Renderer\ContentForgeHtmlMicroModuleRenderer;
use Base3\ContentForge\Renderer\ContentForgeJsonArtifactRenderer;
use Base3\ContentForge\Service\ContentForgeAiService;
use Base3\ContentForge\Service\ContentForgeArtifactRendererRegistry;
use Base3\ContentForge\Service\ContentForgeArtifactService;
use Base3\ContentForge\Service\ContentForgeCapabilityService;
use Base3\ContentForge\Service\ContentForgeConfigService;
use Base3\ContentForge\Service\ContentForgeDecisionService;
use Base3\ContentForge\Service\ContentForgeExportDownloadService;
use Base3\ContentForge\Service\ContentForgeExportService;
use Base3\ContentForge\Service\ContentForgeExporterRegistry;
use Base3\ContentForge\Service\ContentForgeExportTargetRegistry;
use Base3\ContentForge\Service\ContentForgeJsonStorageService;
use Base3\ContentForge\Service\ContentForgeMaterialIntakeService;
use Base3\ContentForge\Service\ContentForgeMaterialParserRegistry;
use Base3\ContentForge\Service\ContentForgeProjectService;
use Base3\ContentForge\Service\ContentForgeProposalService;
use Base3\ContentForge\Service\ContentForgeSectionTemplateRegistry;
use Base3\ContentForge\Service\ContentForgeWorkbenchService;
use Base3\ContentForge\Service\ContentForgeWorkflowDefinitionService;
use Base3\ContentForge\Service\ContentForgeWorkflowNodeHandlerRegistry;
use Base3\ContentForge\Service\ContentForgeWorkflowRunnerService;
use Base3\ContentForge\StepHandler\ContentForgeExportStepHandler;
use Base3\ContentForge\Template\ContentForgeChecklistSectionTemplate;
use Base3\ContentForge\Template\ContentForgeFaqSectionTemplate;
use Base3\ContentForge\Template\ContentForgeInformationSectionTemplate;
use Base3\ContentForge\Template\ContentForgeMicroLearningSectionTemplate;
use Base3\ContentForge\StepHandler\ContentForgeHtmlMicroModuleStepHandler;

class ContentForgePlugin implements IPlugin {

	public function __construct(private readonly IContainer $container) {}

	// Implementation of IBase

	public static function getName(): string {
		return 'contentforgeplugin';
	}

	// Implementation of IPlugin

	public function init() {
		$this->container
			->set(self::getName(), $this, IContainer::SHARED)

			// ContentForge core services. BASE3 host services stay registered by the host system.
			->set(IContentForgeConfigService::class, fn($c) => new ContentForgeConfigService(
				$c->get(IConfiguration::class)
			), IContainer::SHARED)

			->set(IContentForgeJsonStorageService::class, fn($c) => new ContentForgeJsonStorageService(
				$c->get(ILogger::class)
			), IContainer::SHARED)

			->set(IContentForgeAiService::class, fn($c) => new ContentForgeAiService(
				$c->get(ISettingsStore::class),
				[
					new ContentForgeMistralChatAiProvider(),
					new ContentForgeDummyAiProvider()
				],
				$c->get(ILogger::class)
			), IContainer::SHARED)

			->set(IContentForgeProjectService::class, fn($c) => new ContentForgeProjectService(
				$c->get(IContentForgeJsonStorageService::class)
			), IContainer::SHARED)

			->set(IContentForgeWorkflowDefinitionService::class, fn($c) => new ContentForgeWorkflowDefinitionService(), IContainer::SHARED)

			->set(IContentForgeWorkflowNodeHandlerRegistry::class, fn($c) => new ContentForgeWorkflowNodeHandlerRegistry(
				$c->get(IClassMap::class),
				[
					new ContentForgeHtmlMicroModuleStepHandler(
						$c->get(IContentForgeAiService::class),
						$c->get(ILogger::class)
					),
					new ContentForgeExportStepHandler(
						$c->get(IContentForgeExportService::class)
					)
				]
			), IContainer::SHARED)

			->set(IContentForgeMaterialParserRegistry::class, fn($c) => new ContentForgeMaterialParserRegistry(
				$c->get(IClassMap::class),
				[
					new ContentForgePlainTextParser()
				]
			), IContainer::SHARED)

			->set(IContentForgeSectionTemplateRegistry::class, fn($c) => new ContentForgeSectionTemplateRegistry(
				$c->get(IClassMap::class),
				$c->get(ITranslation::class),
				[
					new ContentForgeMicroLearningSectionTemplate(),
					new ContentForgeInformationSectionTemplate(),
					new ContentForgeChecklistSectionTemplate(),
					new ContentForgeFaqSectionTemplate()
				]
			), IContainer::SHARED)

			->set(IContentForgeArtifactRendererRegistry::class, fn($c) => new ContentForgeArtifactRendererRegistry(
				$c->get(IClassMap::class),
				[
					new ContentForgeHtmlMicroModuleRenderer(),
					new ContentForgeJsonArtifactRenderer()
				]
			), IContainer::SHARED)

			->set(IContentForgeExporterRegistry::class, fn($c) => new ContentForgeExporterRegistry(
				$c->get(IClassMap::class),
				[
					new ContentForgeHtmlPackageExporter(),
					new ContentForgeScorm12Exporter(),
					new ContentForgePdfDocumentExporter(),
					new ContentForgeDocxDocumentExporter(),
					new ContentForgePptxPresentationExporter()
				]
			), IContainer::SHARED)

			->set(IContentForgeExportTargetRegistry::class, fn($c) => new ContentForgeExportTargetRegistry(
				$c->get(IClassMap::class),
				[
					new ContentForgeDownloadExportTarget(
						$c->get(ILinkTargetService::class),
						$c->get(IContentForgeJsonStorageService::class)
					),
					new ContentForgeFileStorageExportTarget()
				]
			), IContainer::SHARED)

			->set(IContentForgeMaterialIntakeService::class, fn($c) => new ContentForgeMaterialIntakeService(
				$c->get(IContentForgeJsonStorageService::class)
			), IContainer::SHARED)

			->set(IContentForgeProposalService::class, fn($c) => new ContentForgeProposalService(
				$c->get(IContentForgeJsonStorageService::class)
			), IContainer::SHARED)

			->set(IContentForgeArtifactService::class, fn($c) => new ContentForgeArtifactService(
				$c->get(IContentForgeJsonStorageService::class)
			), IContainer::SHARED)

			->set(IContentForgeDecisionService::class, fn($c) => new ContentForgeDecisionService(
				$c->get(IContentForgeJsonStorageService::class),
				$c->get(IContentForgeProposalService::class),
				$c->get(IContentForgeArtifactService::class)
			), IContainer::SHARED)

			->set(IContentForgeWorkflowRunnerService::class, fn($c) => new ContentForgeWorkflowRunnerService(
				$c->get(IContentForgeJsonStorageService::class),
				$c->get(IContentForgeProjectService::class),
				$c->get(IContentForgeWorkflowDefinitionService::class),
				$c->get(IContentForgeWorkflowNodeHandlerRegistry::class),
				$c->get(IContentForgeMaterialIntakeService::class),
				$c->get(IContentForgeProposalService::class),
				$c->get(IContentForgeDecisionService::class),
				$c->get(IContentForgeArtifactService::class)
			), IContainer::SHARED)

			->set(IContentForgeExportService::class, fn($c) => new ContentForgeExportService(
				$c->get(IContentForgeExporterRegistry::class),
				$c->get(IContentForgeExportTargetRegistry::class)
			), IContainer::SHARED)

			->set(IContentForgeCapabilityService::class, fn($c) => new ContentForgeCapabilityService(
				$c->get(IContentForgeWorkflowDefinitionService::class),
				$c->get(IContentForgeWorkflowNodeHandlerRegistry::class),
				$c->get(IContentForgeMaterialParserRegistry::class),
				$c->get(IContentForgeArtifactRendererRegistry::class),
				$c->get(IContentForgeExporterRegistry::class),
				$c->get(IContentForgeExportTargetRegistry::class),
				$c->get(IContentForgeSectionTemplateRegistry::class)
			), IContainer::SHARED)


			// Routable download endpoint generated through ILinkTargetService.
			->set(ContentForgeExportDownloadService::getName(), fn($c) => new ContentForgeExportDownloadService(
				$c->get(IContentForgeJsonStorageService::class),
				$c->get(IRequest::class),
				$c->get(ITranslation::class),
				$c->get(ILogger::class)
			), IContainer::SHARED)

			->set(ContentForgeExportDownloadService::class, fn($c) => new ContentForgeExportDownloadService(
				$c->get(IContentForgeJsonStorageService::class),
				$c->get(IRequest::class),
				$c->get(ITranslation::class),
				$c->get(ILogger::class)
			), IContainer::SHARED)

			// Routable service name used by the widget via ILinkTargetService.
			->set(ContentForgeWorkbenchService::getName(), fn($c) => new ContentForgeWorkbenchService(
				$c->get(IContentForgeProjectService::class),
				$c->get(IContentForgeWorkflowDefinitionService::class),
				$c->get(IContentForgeWorkflowRunnerService::class),
				$c->get(IContentForgeMaterialIntakeService::class),
				$c->get(IContentForgeProposalService::class),
				$c->get(IContentForgeCapabilityService::class),
				$c->get(IContentForgeSectionTemplateRegistry::class),
				$c->get(IContentForgeJsonStorageService::class),
				$c->get(IRequest::class),
				$c->get(ITranslation::class),
				$c->get(ILogger::class)
			), IContainer::SHARED)

			->set(ContentForgeWorkbenchService::class, fn($c) => new ContentForgeWorkbenchService(
				$c->get(IContentForgeProjectService::class),
				$c->get(IContentForgeWorkflowDefinitionService::class),
				$c->get(IContentForgeWorkflowRunnerService::class),
				$c->get(IContentForgeMaterialIntakeService::class),
				$c->get(IContentForgeProposalService::class),
				$c->get(IContentForgeCapabilityService::class),
				$c->get(IContentForgeSectionTemplateRegistry::class),
				$c->get(IContentForgeJsonStorageService::class),
				$c->get(IRequest::class),
				$c->get(ITranslation::class),
				$c->get(ILogger::class)
			), IContainer::SHARED);
	}
}
