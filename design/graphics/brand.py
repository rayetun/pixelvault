# -*- coding: utf-8 -*-
"""Harborline Coffee Roasters — the invented brand whose assets fill the demo.

Nine designed pieces for the Gallery block. Everything is drawn from shapes
and type here, so the files are ours to publish and to let visitors download.
"""
import io

# A simple harbour/anchor-ish mark: a cup silhouette over a wave.
MARK = u"""<svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="60" cy="60" r="56" stroke="{c}" stroke-width="3" opacity=".45"/>
  <path d="M38 44h38v22a19 19 0 01-19 19 19 19 0 01-19-19V44z" stroke="{c}" stroke-width="5" stroke-linejoin="round"/>
  <path d="M76 50h7a9 9 0 010 18h-7" stroke="{c}" stroke-width="5" stroke-linecap="round"/>
  <path d="M30 96c8 0 8-6 15-6s7 6 15 6 8-6 15-6 7 6 15 6" stroke="{c}" stroke-width="5" stroke-linecap="round"/>
  <path d="M50 24c0 6-5 6-5 12M62 20c0 7-5 7-5 14M74 24c0 6-5 6-5 12" stroke="{c}" stroke-width="4" stroke-linecap="round" opacity=".7"/>
</svg>"""

HEAD = u"""<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">
<link rel="stylesheet" href="brand.css"></head><body class="{cls}">"""
FOOT = u"</body></html>"

def page(slug, cls, body):
    io.open(slug + ".html", "w", encoding="utf-8", newline="").write(
        HEAD.format(cls=cls) + body + FOOT)
    print("wrote", slug + ".html")

def lockup(color):
    return (u'<div class="lockup">%s<p class="lockup__name">Harborline</p>'
            u'<div class="lockup__rule"></div>'
            u'<p class="lockup__sub">Coffee Roasters</p></div>'
            % MARK.format(c=color).replace('<svg', '<svg class="lockup__mark"', 1))

# 1 + 2 ── the wordmark, light and dark
page("hl-logo-primary", "", lockup("#0f3d3e"))
page("hl-logo-reverse", "bg-harbor on-dark", lockup("#f5f1e8"))

# 3 ── palette
SW = [("Harbour", "#0f3d3e", "#f5f1e8"), ("Teal", "#1b6b63", "#f5f1e8"),
      ("Sand", "#e8dcc8", "#14201f"), ("Burnt orange", "#c2571f", "#f5f1e8")]
page("hl-palette", "", (
    u'<div class="sheet"><p class="sheet__kicker">Brand guidelines &mdash; 02</p>'
    u'<h1 class="sheet__title">Colour</h1><div class="swatches">'
    + u"".join(u'<div class="sw" style="background:%s;color:%s"><b>%s</b><span>%s</span></div>'
               % (hexv, fg, name, hexv.upper()) for name, hexv, fg in SW)
    + u'</div></div>'))

# 4 ── type specimen
page("hl-typography", "", (
    u'<div class="sheet"><p class="sheet__kicker">Brand guidelines &mdash; 03</p>'
    u'<h1 class="sheet__title">Typography</h1><div class="spec">'
    u'<p class="spec__big">Aa Bb Cc<br>123 &amp;?!</p>'
    u'<div class="spec__row"><em>Display</em><p>Seed to cup, since 2014</p></div>'
    u'<div class="spec__row"><em>Body</em><p class="s">Single-origin beans, roasted in small batches '
    u'at the harbour and delivered within the week.</p></div>'
    u'</div></div>'))

# 5 + 6 ── packaging
def bag(bg, name, variety, foot):
    return (u'<div class="scene"><div class="bag %s"><div class="bag__label">'
            u'<p class="n">%s</p><div class="r"></div><p class="v">%s</p></div>'
            u'<p class="bag__foot">%s</p></div></div>' % (bg, name, variety, foot))

page("hl-packaging-filter", "bg-sand", bag("bg-harbor on-dark", u"Harbour<br>Filter", u"Ethiopia &middot; 250g", u"Roasted at the pier"))
page("hl-packaging-espresso", "bg-cream", bag("bg-burnt on-dark", u"Pier<br>Espresso", u"Brazil &middot; 1kg", u"Roasted at the pier"))

# 7 ── poster
page("hl-poster", "bg-teal on-dark", (
    u'<div class="poster">'
    u'<p class="lockup__sub">Harborline Coffee Roasters</p>'
    u'<h2>Seed to cup, and every step in between.</h2>'
    u'<div class="poster__meta"><span>Est. 2014</span><span>Harbour Road</span>'
    u'<span>harborline.example.com</span></div></div>'))

# 8 ── pattern tile
TILE = MARK.format(c="#1b6b63")
cells = u"".join(u'<i style="background:%s">%s</i>'
                 % (("#f5f1e8", "#e8dcc8")[((i // 6) + (i % 6)) % 2], MARK.format(c=("#1b6b63", "#c2571f")[(i // 6) % 2]))
                 for i in range(36))
page("hl-pattern", "", u'<div class="pattern">%s</div>' % cells)

# 9 ── stationery
page("hl-stationery", "bg-sand", (
    u'<div class="cards">'
    u'<div class="card bg-harbor on-dark card--back">%s'
    u'<p class="lockup__sub">Coffee Roasters</p></div>'
    u'<div class="card card--front" style="background:#f5f1e8">'
    u'<div><p class="nm">Robin Sample</p><p class="ttl">Head of Roasting</p></div>'
    u'<p class="ct">robin@example.com<br>harborline.example.com</p></div>'
    u'</div>' % MARK.format(c="#f5f1e8")))
