# -*- coding: utf-8 -*-
"""Build the demo site's article/social artwork as HTML, for headless Chrome."""
import io, os

FOLDER = ('<svg viewBox="0 0 20 20" fill="%s" xmlns="http://www.w3.org/2000/svg">'
          '<path d="M2 5.5A1.5 1.5 0 013.5 4h3.9l1.6 1.6h7.5A1.5 1.5 0 0118 7.1v8.4a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 012 15.5v-10z"/></svg>')
FILE = ('<svg viewBox="0 0 20 20" fill="none" stroke="%s" stroke-width="1.6" xmlns="http://www.w3.org/2000/svg">'
        '<path d="M11.5 2.5H6A1.5 1.5 0 004.5 4v12A1.5 1.5 0 006 17.5h8a1.5 1.5 0 001.5-1.5V6.5l-4-4z"/>'
        '<path d="M11.5 2.5v4h4"/></svg>')

def row(label, count=None, ico=FOLDER, color="#4f46e5", cls=""):
    n = '<span class="n">%s</span>' % count if count is not None else ""
    return ('<div class="row %s"><span class="row__ico">%s</span><b>%s</b>%s</div>'
            % (cls, ico % color, label, n))

PAGE = u"""<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8">
<link rel="stylesheet" href="gfx.css"></head>
<body class="{bodycls}">
<div class="stripe"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
<div class="grid"></div>
<div class="wrap">
  <div>
    <p class="kicker">{kicker}</p>
    <h1>{title}</h1>
    <p class="sub">{sub}</p>
  </div>
  <div class="art">{art}</div>
</div>
<div class="mark">
  <img src="../../tools/demo-site/pixelvault-demo/assets/logo.svg" alt="">
  <b>PixelVault</b><span>{host}</span>
</div>
</body></html>"""

def panel(path, rows):
    return ('<div class="panel"><div class="panel__bar"><span class="dots">'
            '<i></i><i></i><i></i></span><span class="panel__path">%s</span></div>'
            '<div class="rows">%s</div></div>' % (path, "".join(rows)))

GFX = {}

# 1 ── organise 10,000 files
GFX["organise-10000"] = dict(
    kicker="Guide", bodycls="",
    title=u"How to organise<br>10,000 media files<br><em>without moving one.</em>",
    sub=u"Virtual folders file your library. Every URL stays exactly where it was.",
    art=panel("Media Library &mdash; 10,247 items", [
        row("Brand assets", "1,204", color="#4f46e5", cls="on"),
        row("Logos", "86", color="#6366f1", cls="ind"),
        row("Photography", "948", color="#22d3ee", cls="ind"),
        row("Press kit", "312", color="#f59e0b"),
        row("Product", "4,880", color="#10b981"),
        row("Caf&eacute; locations", "2,106", color="#f43f5e"),
    ]))

# 2 ── press kit as a download page
GFX["press-kit"] = dict(
    kicker="Guide", bodycls="",
    title=u"Publish a client<br>press kit as a<br><em>download page.</em>",
    sub=u"One folder in, one browsable library out &mdash; with a Download-all ZIP.",
    art=panel("harborline.example.com/press/", [
        row("Press kit", "9", color="#f59e0b", cls="on"),
        row("harborline-logo-pack.zip", None, FILE, "#8a93a8", "ind"),
        row("brand-guidelines.pdf", None, FILE, "#8a93a8", "ind"),
        row("press-release-oct.pdf", None, FILE, "#8a93a8", "ind"),
        row("product-spec-sheet.xlsx", None, FILE, "#8a93a8", "ind"),
        row("roastery-exterior.jpg", None, FILE, "#8a93a8", "ind"),
    ]))

# 3 ── migrating from another plugin
GFX["migrate"] = dict(
    kicker="Guide", bodycls="",
    title=u"Moving your folders<br>from another<br><em>media plugin.</em>",
    sub=u"Six importers, a dry run first, and nothing deleted at the far end.",
    art=panel("Tools &rarr; Import folders", [
        row("Scanning existing folders&hellip;", "6", color="#8a93a8"),
        row("Brand assets", "1,204", color="#4f46e5", cls="ind"),
        row("Press kit", "312", color="#f59e0b", cls="ind"),
        row("Product", "4,880", color="#10b981", cls="ind"),
        row("Caf&eacute; locations", "2,106", color="#f43f5e", cls="ind"),
        row("Ready to import &mdash; nothing moved yet", None, color="#10b981"),
    ]))

# 4 ── content folders for posts and pages
GFX["content-folders"] = dict(
    kicker="Guide", bodycls="",
    title=u"Content folders<br>for your posts<br><em>and pages.</em>",
    sub=u"The same tree, now over the content you write &mdash; not just the files you upload.",
    art=panel("Posts &mdash; All posts", [
        row("Editorial", "48", color="#8b5cf6", cls="on"),
        row("Guides", "21", color="#6366f1", cls="ind"),
        row("Release notes", "14", color="#3b82f6", cls="ind"),
        row("Case studies", "13", color="#22d3ee", cls="ind"),
        row("Landing pages", "9", color="#10b981"),
        row("Archive", "126", color="#8a93a8"),
    ]))

# 5 ── the social card
GFX["og"] = dict(
    kicker="pixelvault.rayetun.com", bodycls="og",
    title=u"Folders for your<br>WordPress media.<br><em>Nothing moves.</em>",
    sub=u"Free on WordPress.org. Try every block on the live demo.",
    art=panel("pixelvault.rayetun.com", [
        row("Brand assets", "1,204", color="#4f46e5", cls="on"),
        row("Logos", "86", color="#6366f1", cls="ind"),
        row("Press kit", "312", color="#f59e0b"),
        row("Product", "4,880", color="#10b981"),
        row("Caf&eacute; locations", "2,106", color="#f43f5e"),
    ]))

for slug, g in GFX.items():
    html = PAGE.format(host="pixelvault.rayetun.com", **g)
    io.open(slug + ".html", "w", encoding="utf-8", newline="").write(html)
    print("wrote", slug + ".html")
