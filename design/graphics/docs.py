# -*- coding: utf-8 -*-
"""Sample PDFs for the Harborline asset library, printed from HTML by Chrome."""
import io

MARK = (u'<svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">'
        u'<circle cx="60" cy="60" r="56" stroke="{c}" stroke-width="3" opacity=".45"/>'
        u'<path d="M38 44h38v22a19 19 0 01-19 19 19 19 0 01-19-19V44z" stroke="{c}" stroke-width="5" stroke-linejoin="round"/>'
        u'<path d="M76 50h7a9 9 0 010 18h-7" stroke="{c}" stroke-width="5" stroke-linecap="round"/>'
        u'<path d="M30 96c8 0 8-6 15-6s7 6 15 6 8-6 15-6 7 6 15 6" stroke="{c}" stroke-width="5" stroke-linecap="round"/>'
        u'</svg>')

WRAP = u"""<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">
<title>{title}</title><link rel="stylesheet" href="doc.css"></head><body>{body}</body></html>"""

def cover(title, sub, meta):
    return (u'<section class="page page--cover">'
            u'<div class="brandline">%s<b>Harborline</b></div>'
            u'<div><h1>%s</h1><div class="rule"></div><p style="opacity:.8;max-width:34em">%s</p></div>'
            u'<p class="meta">%s</p></section>' % (MARK.format(c="#f5f1e8"), title, sub, meta))

def foot(left, right):
    return u'<div class="foot"><span>%s</span><span>%s</span></div>' % (left, right)

FICTION = (u'Harborline Coffee Roasters is a fictional company. '
           u'Every name, address and figure in this document is a sample.')

# ── 1. Brand guidelines ───────────────────────────────────────────────────────
guidelines = cover(
    u"Brand<br>Guidelines",
    u"How to use the Harborline wordmark, palette and type across print and screen.",
    u"Version 4.2 &middot; Issued October 2026") + (
    u'<section class="page"><h2>The wordmark</h2>'
    u'<p class="lede">One lockup, two colourways. Nothing else is approved.</p>'
    u'<h3>Clear space</h3>'
    u'<p>Leave clear space on all four sides equal to the height of the cup mark. '
    u'Nothing &mdash; no rule, image or caption &mdash; may enter that space.</p>'
    u'<h3>Minimum size</h3>'
    u'<p>The full lockup may not be reproduced below 24&nbsp;mm wide in print, or '
    u'96&nbsp;px on screen. Below that, use the cup mark on its own.</p>'
    u'<h3>Never</h3>'
    u'<ul><li>Re-draw, outline, or add effects to the mark.</li>'
    u'<li>Stretch or condense the lockup.</li>'
    u'<li>Place the dark lockup on any colour other than sand or cream.</li>'
    u'<li>Rebuild the wordmark in a substitute typeface.</li></ul>'
    u'<div class="note">Source files live in <b>Brand assets &rsaquo; Logos</b>. '
    u'Always start from those rather than from an export.</div>'
    + foot(u"Harborline Brand Guidelines 4.2", u"2") + u'</section>'
    u'<section class="page"><h2>Colour</h2>'
    u'<p class="lede">Harbour carries the brand. Burnt orange is an accent and never a background for body text.</p>'
    u'<div class="chips">'
    u'<div class="chip" style="background:#0f3d3e"><b>Harbour</b><span>#0F3D3E</span></div>'
    u'<div class="chip" style="background:#1b6b63"><b>Teal</b><span>#1B6B63</span></div>'
    u'<div class="chip" style="background:#e8dcc8;color:#14201f"><b>Sand</b><span>#E8DCC8</span></div>'
    u'<div class="chip" style="background:#c2571f"><b>Burnt orange</b><span>#C2571F</span></div>'
    u'</div>'
    u'<h3>Proportion</h3>'
    u'<table><tr><th>Colour</th><th>Share of a layout</th><th>Typical use</th></tr>'
    u'<tr><td>Harbour</td><td class="n">50%</td><td>Covers, packaging, headers</td></tr>'
    u'<tr><td>Cream</td><td class="n">30%</td><td>Body backgrounds</td></tr>'
    u'<tr><td>Sand</td><td class="n">15%</td><td>Secondary panels</td></tr>'
    u'<tr><td>Burnt orange</td><td class="n">5%</td><td>Rules, single accents</td></tr></table>'
    u'<h3>Contrast</h3>'
    u'<p>Cream on Harbour clears 12:1. Burnt orange on cream clears 4.6:1 and is '
    u'approved for headings only, never for text below 14&nbsp;pt.</p>'
    + foot(u"Harborline Brand Guidelines 4.2", u"3") + u'</section>')

# ── 2. Press release ──────────────────────────────────────────────────────────
press = (u'<section class="page">'
    u'<div class="brandline" style="margin-bottom:10mm">%s<b>Harborline</b></div>'
    u'<p style="font-family:var(--mono);font-size:9pt;letter-spacing:.2em;text-transform:uppercase;color:var(--burnt)">For immediate release</p>'
    u'<h2 style="margin-top:4mm">Harborline opens its second roastery on Harbour Road</h2>'
    u'<div class="rule"></div>'
    u'<p class="lede">The roaster will open a second site in the old chandlery at the '
    u'east end of Harbour Road, doubling capacity ahead of the autumn season.</p>'
    u'<p>The new roastery adds a 25&nbsp;kg drum alongside the original 12&nbsp;kg machine, '
    u'and brings green-bean storage onto the same site for the first time. Public '
    u'cupping sessions run every Friday from 9am.</p>'
    u'<p>&ldquo;We have been roasting two streets away for eleven years,&rdquo; said Robin Sample, '
    u'head of roasting. &ldquo;Being able to store, roast and brew under one roof means we '
    u'can cut the time from landing to cup by about a week.&rdquo;</p>'
    u'<h3>Fast facts</h3>'
    u'<table><tr><th>Item</th><th>Detail</th></tr>'
    u'<tr><td>Opening</td><td class="n">2 October 2026</td></tr>'
    u'<tr><td>Site</td><td>The Old Chandlery, Harbour Road</td></tr>'
    u'<tr><td>Capacity</td><td class="n">37 kg per batch cycle</td></tr>'
    u'<tr><td>Staff</td><td class="n">14, of whom 6 are new roles</td></tr></table>'
    u'<h3>Media contact</h3>'
    u'<p>Robin Sample &middot; robin@example.com &middot; harborline.example.com<br>'
    u'Photography and logo files: <b>Press kit</b> folder, available on request.</p>'
    u'<div class="note">%s</div>'
    + foot(u"Press release &middot; October 2026", u"1") + u'</section>') % (MARK.format(c="#0f3d3e"), FICTION)

# ── 3. Product spec sheet ─────────────────────────────────────────────────────
spec = (u'<section class="page">'
    u'<div class="brandline" style="margin-bottom:10mm">%s<b>Harborline</b></div>'
    u'<h2>Harbour Filter &mdash; product specification</h2>'
    u'<div class="rule"></div>'
    u'<p class="lede">Single origin, washed, roasted light for filter brewing.</p>'
    u'<table><tr><th>Field</th><th>Value</th></tr>'
    u'<tr><td>Origin</td><td>Yirgacheffe, Ethiopia</td></tr>'
    u'<tr><td>Process</td><td>Washed, raised-bed dried</td></tr>'
    u'<tr><td>Altitude</td><td class="n">1,900&ndash;2,100 m</td></tr>'
    u'<tr><td>Roast level</td><td class="n">Agtron 72</td></tr>'
    u'<tr><td>Pack sizes</td><td class="n">250 g, 1 kg</td></tr>'
    u'<tr><td>Shelf life</td><td class="n">12 months unopened</td></tr>'
    u'<tr><td>Case</td><td class="n">12 &times; 250 g</td></tr>'
    u'<tr><td>Barcode</td><td class="n">5012345 678900</td></tr></table>'
    u'<h3>Brewing</h3>'
    u'<table><tr><th>Method</th><th>Dose</th><th>Water</th><th>Time</th></tr>'
    u'<tr><td>V60</td><td class="n">18 g</td><td class="n">300 ml at 94&deg;C</td><td class="n">2:45</td></tr>'
    u'<tr><td>Batch brew</td><td class="n">60 g</td><td class="n">1 L at 96&deg;C</td><td class="n">6:00</td></tr>'
    u'<tr><td>Cafeti&egrave;re</td><td class="n">30 g</td><td class="n">500 ml at 95&deg;C</td><td class="n">4:00</td></tr></table>'
    u'<h3>Tasting</h3>'
    u'<p>Bergamot and white peach up front, a jasmine middle, and a clean black-tea '
    u'finish. Acidity is high and structured; body is light.</p>'
    u'<div class="note">%s</div>'
    + foot(u"Spec sheet &middot; Harbour Filter", u"1") + u'</section>') % (MARK.format(c="#0f3d3e"), FICTION)

for slug, title, body in [
    ("doc-brand-guidelines", u"Harborline Brand Guidelines 4.2", guidelines),
    ("doc-press-release", u"Harborline press release", press),
    ("doc-spec-harbour-filter", u"Harbour Filter specification", spec),
]:
    io.open(slug + ".html", "w", encoding="utf-8", newline="").write(
        WRAP.format(title=title, body=body))
    print("wrote", slug + ".html")
