# ContentForge

Version: 0.1.32

ContentForge is a BASE3 plugin for human-in-the-loop artifact production. It provides a step-widget workflow for collecting source materials, generating a structured proposal, reviewing sections, requesting focused changes, editing manually and exporting the accepted result.

## Current focus

Patch 0.1.32 fixes the PPTX exporter package structure for stricter Microsoft PowerPoint compatibility. The exporter still creates one title slide plus one slide per generated ContentForge section, but now includes the required OpenXML relationships, document properties, presentation properties, view properties, table style part and a complete theme formatting scheme.

## Main concepts

- Project
- Material
- Workflow instance
- Proposal
- Decision
- Artifact revision
- Section template
- Exporter
- Export target
- Delivered export

## Current widget flow

1. Add source materials in the right-side material panel.
2. Choose a document template and target size.
3. Create a proposal.
4. Review generated sections.
5. Select sections and request changes, or edit manually.
6. Add, duplicate, delete or reorder sections.
7. Choose an export template unless it is fixed by integration.
8. Accept the proposal and receive a delivered export.

## Material types

- Text
- Web link

The same material panel is intended to support future upload material types such as PDF, DOCX and PPTX.

## Export templates

- HTML package
- SCORM 1.2 package
- PDF document
- DOCX document
- PPTX presentation

## Export targets

- `contentforgedownloadexporttarget`: default target; creates a download link through BASE3 `ILinkTargetService`.
- `contentforgefilestorageexporttarget`: writes the export package to `var/exports` without creating a public URL.

More target implementations can be added for host integrations.

## Integration docs

See the `docs/` directory:

- `docs/INTEGRATION.md`
- `docs/SETDATA.md`
- `docs/EXPORT_TARGETS.md`
- `docs/EXPORTERS.md`
- `docs/DOWNLOAD_ENDPOINT.md`

## Patch 0.1.32 note

PPTX exports now use a stricter OpenXML package structure for Microsoft PowerPoint compatibility. The exporter still creates one title slide plus one slide per generated ContentForge section, but now includes the required package properties, presentation properties, view properties, table style part, slide-layout relationship and a complete theme formatting scheme.

## Documentation

- [Frequently Asked Questions](docs/faq.md)
- [Privacy and data processing](PRIVACY.md)

## Discoverable settings entry

`ContentforgeSettingsTab` provides the independent ContentForge main category,
and `ContentforgeworkbenchSettingsTab` adds the existing `contentforgeworkbenchdisplay`
as a child of that category for a native host administrator in the BASE3
`development` audience. The display itself remains a compatibility name for
`ContentForgeStepWidgetDisplay` and is still independently embeddable as before.
The new tab does not change ContentForge's project persistence, workflow APIs,
export behavior or the existing caller authorization model. No second endpoint,
service or project configuration is introduced.
