#!/usr/bin/env python3
"""
Baut alle Logo-Dateien in public/assets/img/ aus der Kundenvorlage (SAR-132).

    python3 scripts/logo-ableitungen.py

Braucht nur Pillow und NumPy. Die Website selbst hat weiterhin keinen Build-Step.

DIE VORLAGE LIEGT AUF SCHWARZ. Sarahs Logo kam per WhatsApp, und dabei ist der
durchsichtige Grund schwarz geworden. Das lässt sich zurückrechnen, weil das
Schwarz im Logo keins ist: Die Schrift ist #231F20, der Grund exakt #000000.
Jeder Bildpunkt ist also „Logofarbe mal Deckkraft", und die Deckkraft ergibt
sich aus der Helligkeit. Es wird nichts gezeichnet und nichts ergänzt.

DAS GRÜN WIRD ANGEGLICHEN. Geliefert war #4CBB38, Sanders Grün ist #43A22A
(`--accent-surface` in theme.css). Die Struktur des Pinselstrichs bleibt.

Kommt eine neue Vorlage, müssen FELDER und die Bezugsfarben neu gemessen
werden. Ändert sich das Seitenverhältnis, gehören die width/height-Angaben in
partials/nav.php, admin/layout.php, admin/login.php,
admin/passwort-vergessen.php und admin/zugang-setzen.php mit angefasst.
"""
from pathlib import Path

import numpy as np
from PIL import Image, ImageFilter

WURZEL  = Path(__file__).resolve().parent.parent
VORLAGE = WURZEL / 'assets-quellen' / 'fahrlehrerin_sarah_logo.jpg'
MASTER  = WURZEL / 'assets-quellen' / 'logo-sarah-original-freigestellt.png'
ZIEL    = WURZEL / 'public' / 'assets' / 'img'

SANDER = np.array([67, 162, 42.])      # --accent-surface
BG     = (255, 255, 255)               # Grund für App-Icon und Teilen-Bild
HELL   = np.array([245, 245, 245.])    # --footer-text
DUNKEL = np.array([17, 17, 17.])       # --bg-footer

# Lage der Teile in der Vorlage (x0, y0, x1, y1) und ihre Farbe
FELDER = {
    'lenkrad':  ((990, 500, 1402, 908), (35, 31, 32)),
    'name':     ((664, 915, 1712, 1056), (35, 31, 32)),
    'sarah':    ((660, 1074, 1720, 1524), (76, 187, 56)),
    'klasse':   ((770, 1536, 1714, 1634), (35, 31, 32)),
    'handicap': ((824, 1668, 1672, 1772), (75, 76, 79)),
}
BOGEN_GRUEN = np.array([74, 183, 54.])
BOGEN_VOLL  = 105.   # ab dieser Helligkeit gilt der Pinselstrich als deckend


def angleichen(rgb, bezug):
    """Grüne Bildpunkte auf Sanders Grün ziehen, Grau und Weiß nicht anfassen."""
    gruen = np.clip((rgb[..., 1] - np.maximum(rgb[..., 0], rgb[..., 2])) / 90, 0, 1)[..., None]
    return rgb * (1 - gruen) + rgb * (SANDER / bezug) * gruen


def freistellen():
    """Liefert (Bogen, Inhalt, Inhalt für dunklen Grund) als RGBA-Felder."""
    a = np.array(Image.open(VORLAGE).convert('RGB')).astype(float)
    hell = a.max(axis=2)
    leer = np.zeros((*hell.shape, 4))
    bogen, inhalt, inhalt_hell = leer.copy(), leer.copy(), leer.copy()
    innen = np.zeros(hell.shape, bool)

    for name, ((x0, y0, x1, y1), farbe) in FELDER.items():
        s = np.s_[y0:y1, x0:x1]
        innen[s] = True
        farbe = np.array(farbe, float)
        deckung = np.clip((hell[s] - 3) / (farbe.max() - 6), 0, 1)
        ziel = np.broadcast_to(SANDER if name == 'sarah' else farbe, a[s].shape)
        licht = {'sarah': SANDER, 'handicap': np.array([190, 192, 195.])}.get(name, HELL)
        ziel_hell = np.broadcast_to(licht, a[s].shape)
        if name == 'lenkrad':   # das Piktogramm ist weiß, auf dunklem Grund dunkel
            w = np.clip((hell[s] - 35) / 220, 0, 1)[..., None]
            ziel = ziel * (1 - w) + 255 * w
            ziel_hell = ziel_hell * (1 - w) + DUNKEL * w
        inhalt[s] = np.dstack([ziel, deckung * 255])
        inhalt_hell[s] = np.dstack([ziel_hell, deckung * 255])

    deckung = np.where(innen, 0, np.clip((hell - 6) / (BOGEN_VOLL - 6), 0, 1))
    # Am Rand zum Schwarz zählt die hellste Farbe in der Nähe als volle Deckung.
    # Sonst bekäme der weiße Streifen auf hellem Grund eine graue Umrandung.
    grau = Image.fromarray(hell.astype(np.uint8))
    rand = (np.array(grau.filter(ImageFilter.MinFilter(9))) < 8) & ~innen
    umfeld = np.maximum(np.array(grau.filter(ImageFilter.MaxFilter(11))).astype(float), BOGEN_VOLL)
    deckung = np.where(rand, np.clip((hell - 6) / (umfeld - 6), 0, 1), deckung)
    farbe = a / np.maximum(deckung, .06)[..., None]
    # JPEG speichert Farbe gröber als Helligkeit, dünne Ränder sind deshalb grau.
    # Ihr Farbton kommt aus dem Strich direkt daneben, die Form bleibt unberührt.
    weich = np.array(Image.fromarray(a.astype(np.uint8)).filter(ImageFilter.GaussianBlur(5))).astype(float)
    weich *= (umfeld / np.maximum(weich.max(axis=2), 1))[..., None]
    farbe = np.where(rand[..., None], weich, farbe)
    farbe *= np.minimum(1, 255 / np.maximum(farbe.max(axis=2), 1))[..., None]
    bogen[...] = np.dstack([angleichen(farbe, BOGEN_GRUEN), deckung * 255])
    return bogen, inhalt, inhalt_hell


def bild(*teile):
    """Die Teile überschneiden sich nicht, deshalb reicht ein Übereinanderlegen."""
    b = Image.new('RGBA', (teile[0].shape[1], teile[0].shape[0]))
    for t in teile:
        b.alpha_composite(Image.fromarray(t.round().clip(0, 255).astype(np.uint8), 'RGBA'))
    return b


def auf_hoehe(b, hoehe):
    """Verkleinern mit vormultiplizierter Deckkraft, sonst entstehen Farbsäume."""
    return b.convert('RGBa').resize((round(b.width * hoehe / b.height), hoehe), Image.LANCZOS).convert('RGBA')


def buehne(b, breite, hoehe, inhalt, grund=None):
    klein = auf_hoehe(b, inhalt)
    flaeche = Image.new('RGBA', (breite, hoehe), (*grund, 255) if grund else (0, 0, 0, 0))
    flaeche.alpha_composite(klein, ((breite - klein.width) // 2, (hoehe - klein.height) // 2))
    return flaeche


def main():
    bogen, inhalt, inhalt_hell = freistellen()
    voll = bild(bogen, inhalt)
    kasten = voll.getchannel('A').point(lambda v: 255 if v > 40 else 0).getbbox()
    voll, dunkel, nur_bogen = (b.crop(kasten) for b in (voll, bild(bogen, inhalt_hell), bild(bogen)))
    voll.save(MASTER, optimize=True)

    lenkrad = np.zeros_like(inhalt)
    x0, y0, x1, y1 = FELDER['lenkrad'][0]
    lenkrad[y0:y1, x0:x1] = inhalt[y0:y1, x0:x1]
    schrift = inhalt.copy()
    schrift[y0:y1, x0:x1] = 0
    wortmarke = bild(schrift)
    wortmarke = wortmarke.crop(wortmarke.getbbox())

    def webp(b, name):
        b.save(ZIEL / name, 'WEBP', quality=90, method=6)
        print(f'  {name:<24} {b.width}x{b.height}')

    webp(auf_hoehe(voll, 300), 'logo-sarah-klein.webp')
    webp(auf_hoehe(voll, 947), 'logo-sarah-hero.webp')
    webp(auf_hoehe(dunkel, 462), 'logo-sarah-hell.webp')
    webp(auf_hoehe(nur_bogen, 1155), 'logo-bogen.webp')
    webp(auf_hoehe(bild(bogen, lenkrad).crop(kasten), 231), 'logo-signet.webp')
    webp(auf_hoehe(wortmarke, round(600 * wortmarke.height / wortmarke.width)), 'logo-wortmarke.webp')

    # Im Browser-Tab nur der Bogen: Bei 48 px wäre die Schrift ein grauer Fleck.
    buehne(nur_bogen, 48, 48, 46).save(ZIEL / 'favicon.png')
    buehne(voll, 180, 180, 156, BG).convert('RGB').save(ZIEL / 'apple-touch-icon.png')
    buehne(voll, 1200, 630, 521, BG).convert('RGB').save(
        ZIEL / 'logo-sarah-teilen.jpg', quality=90, optimize=True, progressive=True)


if __name__ == '__main__':
    main()
