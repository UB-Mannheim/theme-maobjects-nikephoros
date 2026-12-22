# Repository guide

This is the Nikephoros theme for Omeka Classic, derived from MAObjects and
Center Row and styled for the University of Mannheim. It focuses on database
and listing-style instances, such as bibliographies.

- [theme.ini](theme.ini): theme metadata, version, and Omeka compatibility.
- [config.ini](config.ini): theme settings and their defaults.
- [custom.php](custom.php): theme initialization and display filters.
- [functions.php](functions.php): shared helpers for navigation, media, and rendering.
- [index.php](index.php): homepage template.
- [common/](common/): shared header, footer, navigation, and option-driven styles.
- [items/](items/), [collections/](collections/), and [search/](search/): public page templates.
- [exhibit-builder/](exhibit-builder/), [admin-tools/](admin-tools/), and [corrections/](corrections/): plugin-specific template overrides.
- [css/sass/](css/sass/): Sass sources; compiled stylesheets are kept in [css/](css/).
- [js/](js/): theme scripts and bundled JavaScript libraries.
- [gulpfile.js](gulpfile.js) and [package.json](package.json): stylesheet build tasks and dependencies.
- [.gitattributes](.gitattributes): files excluded from release archives.
- [README.md](README.md) and [docs/](docs/): installation, usage, and theme option documentation.
- [CHANGELOG.md](CHANGELOG.md): changes and release history.
- [LICENSE](LICENSE): license terms.

## Related theme

[MAObjects](https://github.com/UB-Mannheim/theme-maobjects) is the upstream
theme, maintained in a separate repository. When merging shared templates,
helpers, or styles, preserve Nikephoros's AvantSearch routes, custom item
navigation, Corrections overrides, theme identity, and additional Sass imports.

## Development and validation

- Edit Sass sources for stylesheet changes, then run `npm install` if needed
  and `npx gulp css`. Include the corresponding compiled CSS in the change.
  Use `npx gulp css:watch` while working on styles.
- Keep theme-specific style changes in `css/sass/_maobjects.scss` where possible,
  using overrides to preserve upstream styles in files such as `_screen.scss`
  and `_mobile.scss`. Edit those upstream files only when an override is not
  practical. Keep Nikephoros-specific overrides in `_nikephoros.scss` and
  AvantSearch overrides in `_avantsearch.scss`, imported after `_maobjects.scss`.
- Check changed PHP files with `php -l <FILE>`. The `npm test` entry is a
  placeholder, not an automated test suite.
- Verify affected pages and theme settings in Omeka Classic. For layout or
  interaction changes, check desktop and mobile widths and keyboard navigation.
- Keep theme settings, their defaults, and their documentation consistent.
  Preserve Omeka hooks and guard integrations with optional plugins.
- Detailed user documentation lives in [docs/](docs/). Document new features
  and theme options there in the same change, and update the relevant pages
  when existing behavior changes. Keep the overview in [README.md](README.md)
  and the documentation index in [docs/README.md](docs/README.md) current when
  adding or reorganizing documentation.

## Commits and pull requests

- One task per branch and pull request, created from `master`. No unrelated
  cosmetic changes.
- Add explanatory comments or documentation for new code, explaining its purpose
  and any non-obvious behavior.
- Never mention local instances or their URLs, paths, or configuration in code,
  documentation, commits, or pull requests.
- Commits are signed off (`git commit -s`). Work materially shaped by an AI
  tool also carries an `Assisted-by` trailer before the sign-off, and no
  `Co-Authored-By` for the tool:

  ```
  Assisted-by: <ModelName> <Version> (<Vendor>)
  Signed-off-by: Jane Doe <jane@example.org>
  ```

## Releases

Follow [Omeka's addon release instructions](https://omeka.org/s/docs/developer/register_an_addon/).
Update the versions in `theme.ini` and `package.json` and the release entry in
`CHANGELOG.md` before tagging a release. Ensure compiled CSS is up to date.
Create the release ZIP with Git's `archive` command so `.gitattributes`
exclusions are applied (replace `<VERSION>` and `<TAG>` with the release
version and tag):

```sh
git archive --format=zip --prefix=nikephoros/ --output=nikephoros-<VERSION>.zip <TAG>
```

The ZIP must contain a single top-level `nikephoros/` directory matching the
registered addon directory. Attach this ZIP to the GitHub release instead of
using GitHub's automatically generated source archive.
