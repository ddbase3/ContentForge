# ContentForge DI

Version: 0.1.28

## Host services expected from BASE3

The host must provide these base services. They are not registered by ContentForge:

```text
Base3\CoreFoundation\Api\IContainer
Base3\CoreFoundation\Api\IClassMap
Base3\CoreFoundation\Api\IRequest
Base3\CoreFoundation\Configuration\Api\IConfiguration
Base3\CoreFoundation\Settings\Api\ISettingsStore
Base3\CoreFoundation\LinkTarget\Api\ILinkTargetService
Base3\CoreFoundation\Logger\Api\ILogger
Base3\CoreFoundation\Api\IMvcView
Base3\CoreFoundation\Api\IAssetResolver
```

## ContentForge services registered by ContentForgePlugin

`ContentForgePlugin::init()` registers the ContentForge-specific services:

```text
Base3\ContentForge\Api\IContentForgeConfigService
Base3\ContentForge\Api\IContentForgeJsonStorageService
Base3\ContentForge\Api\IContentForgeAiService
Base3\ContentForge\Api\IContentForgeProjectService
Base3\ContentForge\Api\IContentForgeMaterialIntakeService
Base3\ContentForge\Api\IContentForgeWorkflowDefinitionService
Base3\ContentForge\Api\IContentForgeWorkflowNodeHandlerRegistry
Base3\ContentForge\Api\IContentForgeMaterialParserRegistry
Base3\ContentForge\Api\IContentForgeArtifactRendererRegistry
Base3\ContentForge\Api\IContentForgeExporterRegistry
Base3\ContentForge\Api\IContentForgeExportTargetRegistry
Base3\ContentForge\Api\IContentForgeProposalService
Base3\ContentForge\Api\IContentForgeArtifactService
Base3\ContentForge\Api\IContentForgeDecisionService
Base3\ContentForge\Api\IContentForgeWorkflowRunnerService
Base3\ContentForge\Api\IContentForgeExportService
Base3\ContentForge\Api\IContentForgeCapabilityService
Base3\ContentForge\Api\IContentForgeSectionTemplateRegistry
Base3\ContentForge\Service\ContentForgeWorkbenchService
contentforgeworkbenchservice
```

## Local runtime implementations

The MVP runtime implementations are wired locally into the ContentForge registries:

```text
Base3\ContentForge\StepHandler\ContentForgeHtmlMicroModuleStepHandler
Base3\ContentForge\StepHandler\ContentForgeExportStepHandler
Base3\ContentForge\Parser\ContentForgePlainTextParser
Base3\ContentForge\Renderer\ContentForgeHtmlMicroModuleRenderer
Base3\ContentForge\Renderer\ContentForgeJsonArtifactRenderer
Base3\ContentForge\Exporter\ContentForgeHtmlPackageExporter
Base3\ContentForge\Exporter\ContentForgeScorm12Exporter
Base3\ContentForge\Exporter\ContentForgePdfDocumentExporter
Base3\ContentForge\ExportTarget\ContentForgeDownloadExportTarget
```

The first AI providers are wired directly into `ContentForgeAiService`:

```text
Base3\ContentForge\AiProvider\ContentForgeMistralChatAiProvider
Base3\ContentForge\AiProvider\ContentForgeDummyAiProvider
```

The first section templates are wired directly into `ContentForgeSectionTemplateRegistry`:

```text
Base3\ContentForge\Template\ContentForgeMicroLearningSectionTemplate
Base3\ContentForge\Template\ContentForgeInformationSectionTemplate
Base3\ContentForge\Template\ContentForgeChecklistSectionTemplate
Base3\ContentForge\Template\ContentForgeFaqSectionTemplate
```

`IClassMap` discovery is still used as an extension mechanism for workflow handlers, parsers, renderers, exporters, export targets and section templates.

## SettingsStore records for Mistral

The real AI path expects:

```text
connection/mistral
service-llm/mistral_default
```

The configured `service-llm/mistral_default` entry should reference `connection=mistral` and use `driver=mistral-chat`.

## Writable paths

The file-based MVP requires:

```text
ContentForge/var/data
ContentForge/var/exports
```

Both paths must be writable by PHP.

## Registry priority note

Locally wired implementations passed into the ContentForge registries take precedence over same-name implementations returned by `IClassMap`. This keeps the MVP runtime predictable because local instances are constructed with the explicit ContentForge dependencies from `ContentForgePlugin::init()`.

## Material intake notes

Web link intake uses PHP HTTP capabilities in `ContentForgeMaterialIntakeService`. It prefers cURL when available and falls back to stream wrappers. No extra BASE3 host service is required for the MVP web link type.

## Routable ContentForge services

```text
contentforgeworkbenchservice
contentforgeexportdownloadservice
```

`contentforgeexportdownloadservice` is used by the default download export target and should be linkable through BASE3 `ILinkTargetService`.

## Cross-plugin export targets

`ContentForgeExportTargetRegistry` first checks the locally wired targets from `ContentForgePlugin::init()`. If the configured target name is not local, it resolves the target through BASE3 `IClassMap`:

```php
$classMap->getInstanceByInterfaceName(
	IContentForgeExportTarget::class,
	'contentforgeiliasfileexporttarget'
);
```

This allows host plugins to provide their own delivery or placement targets without modifying ContentForge.

The target's `getName()` value must follow the BASE3 convention: lowercase class name.

## Cross-plugin exporter discovery

`IContentForgeExporterRegistry` uses `IClassMap` to discover `IContentForgeExporter` implementations outside the ContentForge plugin. This is required for customer-specific exporters and host-specific template exporters. Technical names follow the BASE3 convention: `getName()` returns the lowercase class name.
