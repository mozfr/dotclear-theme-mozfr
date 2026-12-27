# MozFR theme for Dotclear

The theme of the mozfr.org blogs (blog.mozfr.org, tech.mozfr.org), with the look
of www.mozfr.org, planete.mozfr.org and forums.mozfr.org: Inter and Zilla Slab,
the mozfr palette, white cards, pill buttons, the "mozfr" badge and the dark
footer with the rainbow border. Light or dark follows the visitor's system
setting.

It is made for mozfr only: links and French texts are written into the
templates, and it is not distributed on DotAddict.

## Files

```
mozfr/              # the theme (the folder name is the theme id)
├── _define.php
├── style.css       # the whole stylesheet
├── tpl/            # header, footer, favicon; the rest is Dotclear's "dotty"
├── fonts/          # SIL OFL 1.1
├── screenshot.jpg  # preview in the admin theme list
└── img/
```

The theme has no parent theme and no JavaScript.

## Install

1. Copy the `mozfr/` folder into the blog's themes folder.
2. In the admin: Blog appearance → choose **MozFR**.

Blogs that share a Dotclear install share the theme folder.

Widgets are those of the blog: "navigation" and "extra" go in the sidebar,
"custom" in the footer. A menu set up with the Simple menu plugin appears under
the blog title.

## Keeping in step with www.mozfr.org

The header links are in `mozfr/tpl/_top.html` and the footer links in
`mozfr/tpl/_footer.html`, copied from `source/cecil.yml` in
[mozfr/www](https://github.com/mozfr/www). The palette is at the top of
`mozfr/style.css`.

`_top.html` and `_footer.html` are adapted from Dotclear's templates
(AGPL-3.0). Check them after a major Dotclear update.
