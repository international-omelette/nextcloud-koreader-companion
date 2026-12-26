---
description: Analyze changes and create a draft GitHub release with intelligent version bumping
argument-hint: [force-version] (optional: major|minor|patch|x.y.z)
---

Create an intelligent draft GitHub release for the KOReader Companion Nextcloud app.

**Process:**
1. **Analyze Changes Since Last Release:**
   - Push all local commits to the remote
   - Get commits since last release/tag
   - Categorize changes (breaking changes, features, fixes, improvements)
   - Parse commit messages for conventional commit patterns

2. **Determine Version Bump:**
   - MAJOR: Breaking changes (BREAKING CHANGE:, ! suffix)
   - MINOR: New features (feat:)  
   - PATCH: Bug fixes (fix:), docs, chore, improvements
   - Use semantic versioning rules

3. **Generate Changelog:**
   - Group changes by category: Added, Changed, Improved, Fixed, Removed
   - Convert technical commit messages to user-friendly descriptions
   - Focus on what users can see and benefit from
   - Follow existing changelog style (high-level, non-technical)
   - **Use one concise bullet point per commit** - avoid over-categorization
   - **Do not use emojis** in release notes

4. **Update info.xml and CHANGELOG.md:**
   - Update the version in appinfo/info.xml
   - Update the changelog in CHANGELOG.md. use the keepachangelog syntax!

5. **Regenerate App Integrity Signature:**
   - Needs `certificates/koreader_companion.{key,crt}` (git-ignored, maintainer's machine only). Without them, stop and hand over to the maintainer.
   - Finish info.xml, CHANGELOG.md and all app code first. They are signed, so any later change invalidates the signature.
   - Use the Composer version pinned in `.github/workflows/release.yml`; other versions can generate different files in `vendor/composer/`.
   - Sign the built tarball's contents, not the working tree. Any Nextcloud `occ` works; this uses the one from `./test_scripts/bootstrap_test_env.sh`:
     ```bash
     TESTENV="${KOREADER_TESTENV:-$HOME/.koreader-testenv}"
     make appstore
     mkdir -p build/sign
     tar -xzf build/artifacts/appstore/koreader_companion.tar.gz -C build/sign
     "$TESTENV/php/php" "$TESTENV/nextcloud/occ" integrity:sign-app \
       --path="$PWD/build/sign/koreader_companion" \
       --privateKey="$PWD/certificates/koreader_companion.key" \
       --certificate="$PWD/certificates/koreader_companion.crt"
     cp build/sign/koreader_companion/appinfo/signature.json appinfo/
     make appstore && make verify
     ```
   - `make verify` must pass. It lists every file that differs from `signature.json`.

6. **Commit All Changes:**
   - Bundle all changes (info.xml, CHANGELOG.md, signature.json) in a single chore commit
   - Add all infrastructure changes to this commit (like updated to @AGENTS.md etc.)
   - Commit message: "chore: prepare release vX.Y.Z"
   - Run `make appstore && make verify` again after committing
   - Push changes to remote `main`

7. **Create Draft:**
   - Create draft release with generated changelog (omit all references to claude code!)
   - Use tag format vX.Y.Z, targeting the release commit on `main`
   - **Do not use emojis** in release notes - keep formatting clean and professional
   - The release title should have this format: "vx.x.x"

8. **Publish (only when the maintainer asks):**
   - Publishing the draft triggers `.github/workflows/release.yml`, which builds the tarball, runs `make verify`, attaches the tarball to the release and uploads it to the Nextcloud app store.
   - The workflow runs from the tagged commit, so fixes to it must be in that commit.
   - If the workflow fails, the release stays public without a tarball. Fix it before announcing the release.
   - Confirm the workflow succeeded: `gh run list --workflow release.yml -L 1`

**Arguments:**
- $ARGUMENTS: Optional version override
  - major, minor, patch - Force specific bump type
  - 1.0.28 - Set exact version
  - Empty - Auto-determine from commits

**Example usage:**
- /draft-release - Auto-analyze and bump version
- /draft-release minor - Force minor version bump
- /draft-release 1.1.0 - Set exact version

**Important:** Claude Code runs with `koreader-companion/` as the working directory.

**Implementation Steps:**
1. **Fetch all tags from remote**: `git fetch --tags`
2. Get last published release tag: `gh release view --json tagName --jq '.tagName'`
   - **CRITICAL:** Use GitHub CLI, NOT `git describe --tags --abbrev=0`
   - Git tags ≠ published GitHub releases
3. Analyze commits: git log --oneline {last-release-tag}..HEAD
   - Handle case where no commits exist since last release
4. Parse conventional commit patterns
5. Determine appropriate version bump
6. Update CHANGELOG.md & info.xml with new version
7. **Regenerate app integrity signature** (Step 5 above)
8. **Commit all changes in single chore commit** (Step 6 above)
9. Generate categorized changelog following existing format
10. Create draft release with GitHub CLI

**Key Commands:**
- Latest published release: `gh release view --json tagName --jq '.tagName'`
- NOT: `git describe --tags --abbrev=0` (gets latest git tag, not published release)