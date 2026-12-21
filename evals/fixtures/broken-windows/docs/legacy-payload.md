# Legacy importer contract

The legacy importer checks that `label` is present and calls `legacyLabel` only with a string. The generic array type is shared with other payload fields. The suppression applies only to this return and should be revisited when the legacy adapter is replaced.

This contract does not apply to `externalCode`.
