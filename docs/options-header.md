# Appearance Options

Shows some examples of appearance options that can be configured in the Omeka theme. For all options, take a look at the [themes README](../README.md) file.

## Header
### Option: Show Top Navigation Child Pages
Check this option to show visible child pages in dropdown menus, including nested pages. Each dropdown includes a link to its parent page.

When unchecked, only top-level navigation links are shown and they lead directly to their pages.

### Options: Logo File, Logo Text and Logo Text Position
Example how they work together:

![Logo Example](assets/ex-header-logo.png)

### Option: Header Image
Upload an image to display a banner below the site header and above the page
content. It fills the available width up to 1100px. If no image is configured,
the banner and its spacing are omitted.

- **Header Image Height** sets a maximum height, for example `300px` or `15rem`. A taller image is cropped without distortion; a shorter image keeps its proportional height. Leave blank, or use `none` or `auto`, for no height limit.
- **Header Image Height For Mobile Devices** overrides that limit at screen widths up to 640px. Leave blank to use the desktop limit.
- **Header Image Position** selects the top, center, or bottom of a cropped image. It has no visible effect when the whole image fits.
- **Alt Text for Header Image** describes a meaningful description for screen readers. Leave it empty when the image is purely decorative.
- **Show Header Image On Homepage** includes the banner on the default or a custom homepage. It is unchecked by default; other public pages show the   configured image regardless of this checkbox.

### Showcase: Searchbar
Example of the searchbar in the header:

![Searchbar Example](assets/ex-header-searchbar.gif)

The **Replace quick search bar with link to items/search** option searches through AvantSearch's `/find` page using the `keywords` parameter in Nikephoros. Its action uses Omeka's site URL, so searches work from nested pages and in subdirectory installations.
