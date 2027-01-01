# Git tree integrity guard

## Failure mode prevented
A Git tree created without `base_tree_sha` is a new root tree, not an incremental update. If only a few replacement blobs are supplied, every unlisted path disappears. A successful Git API response does not prove that the resulting tree is complete.

## Mandatory write procedure
1. Read the current branch head and its complete recursive tree.
2. For an incremental update, create the new tree with the current tree SHA as `base_tree_sha`. Supply only the paths intentionally changed.
3. Before creating a commit or moving a ref, read the candidate tree recursively and compare it with the parent tree.
4. Abort if any path outside the explicit change allowlist is missing, if the root/source structure is incomplete, or if the source file count falls below the established baseline.
5. Update the branch with an expected-head lease. Never force-update the main branch to repair an ordinary incremental change.
6. Confirm the push-triggered workflow is associated with the exact commit and wait for its conclusion. A commit without a matching successful run is not a verified release.

## Automated repository guard
The publishing workflow checks required Joomla template entry points and a minimum cumulative source file count before copying or packaging source. This is a coarse emergency guard; it supplements, and does not replace, the pre-commit recursive tree comparison.

## Recovery record — 2027-01-01
Batch58 was accidentally created as a root tree without preserving the previous tree. It removed the cumulative source, workflow and release archive paths. Recovery commit `0c646e71b12ba17dbd6b975e92178a366bcd287c` restored the complete parent tree and retained the three intended Batch58 files. The restored tree contains 111 entries, including 94 under `source/`. CI run `53094711104` completed successfully.