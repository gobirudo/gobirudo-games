#!/usr/bin/env python3
"""Baixa capas da Wikipedia para /var/www/uploads_loja (roda no SRV-WEB)."""
import json, os, sys, time, urllib.parse, urllib.request

DESTINO = "/var/www/uploads_loja"
AGENTE  = "GobirudoGamesLab/1.0 (portfolio pessoal; https://github.com)"
API     = "https://en.wikipedia.org/api/rest_v1/page/summary/"

CAPAS = [
    ("ff7", "Final Fantasy VII"),
    ("ff5", "Final Fantasy V"),
    ("ff4", "Final Fantasy IV"),
    ("ff8", "Final Fantasy VIII"),
    ("ffmq", "Final Fantasy Mystic Quest"),
    ("ff10", "Final Fantasy X"),
    ("ff9", "Final Fantasy IX"),
    ("bof1", "Breath of Fire (video game)"),
    ("bof2", "Breath of Fire II"),
    ("bof3", "Breath of Fire III"),
    ("bof4", "Breath of Fire IV"),
    ("lufia1", "Lufia & The Fortress of Doom"),
    ("lufia-rol", "Lufia: The Ruins of Lore"),
    ("chrono-trigger", "Chrono Trigger"),
    ("chrono-cross", "Chrono Cross"),
    ("ygo-fm", "Yu-Gi-Oh! Forbidden Memories"),
    ("ygo-dotr", "Yu-Gi-Oh! The Duelists of the Roses"),
    ("cv-los", "Castlevania: Lords of Shadow"),
    ("cv-los2", "Castlevania: Lords of Shadow 2"),
    ("cv-sotn", "Castlevania: Symphony of the Night"),
    ("cv-aria", "Castlevania: Aria of Sorrow"),
    ("gow1", "God of War (2005 video game)"),
    ("gow2", "God of War II"),
    ("gow3", "God of War III"),
    ("gow2018", "God of War (2018 video game)"),
    ("gow-ragnarok", "God of War Ragnarök"),
    ("zelda-oot", "The Legend of Zelda: Ocarina of Time"),
    ("zelda-albw", "The Legend of Zelda: A Link Between Worlds"),
    ("zelda-tp", "The Legend of Zelda: Twilight Princess"),
    ("fe-awakening", "Fire Emblem Awakening"),
    ("dq7", "Dragon Quest VII Reimagined|Dragon Quest VII"),
    ("dq3", "Dragon Quest III HD-2D Remake|Dragon Quest III"),
    ("ninokuni", "Ni no Kuni: Wrath of the White Witch"),
    ("pkm-crystal", "Pokémon Crystal"),
    ("pkm-firered", "Pokémon FireRed and LeafGreen"),
    ("pkm-emerald", "Pokémon Emerald"),
    ("pkm-soulsilver", "Pokémon HeartGold and SoulSilver"),
    ("pkm-oras", "Pokémon Omega Ruby and Alpha Sapphire"),
    ("dai", "Dragon Age: Inquisition"),
    ("secret-of-mana", "Secret of Mana"),
    ("triangle-strategy", "Triangle Strategy"),
    ("sea-of-stars", "Sea of Stars"),
    ("bravely-default", "Bravely Default"),
    ("tales-phantasia", "Tales of Phantasia"),
    ("golden-sun", "Golden Sun (video game)"),
    ("octopath2", "Octopath Traveler II"),
    ("terranigma", "Terranigma"),
    ("suikoden2", "Suikoden II"),
    ("gt2", "Gran Turismo 2"),
    ("nfsu2", "Need for Speed: Underground 2"),
    ("mk8d", "Mario Kart 8 Deluxe|Mario Kart 8"),
    ("fh5", "Forza Horizon 5"),
    ("ctr", "Crash Team Racing"),
    ("pes6", "Pro Evolution Soccer 6"),
    ("thps2", "Tony Hawk's Pro Skater 2"),
    ("nba-jam", "NBA Jam (1993 video game)|NBA Jam"),
    ("rocket-league", "Rocket League"),
    ("fifa98", "FIFA: Road to World Cup 98"),
]

def pegar(url):
    req = urllib.request.Request(url, headers={"User-Agent": AGENTE})
    with urllib.request.urlopen(req, timeout=20) as r:
        return r.read()

def url_da_capa(titulos):
    for titulo in titulos.split("|"):
        try:
            dados = json.loads(pegar(API + urllib.parse.quote(titulo.replace(" ", "_"), safe="")))
        except Exception:
            continue
        img = (dados.get("originalimage") or dados.get("thumbnail") or {}).get("source")
        if img and not img.lower().endswith(".svg"):
            return img
    return None

ok = pulados = 0
falhas = []
for slug, titulos in CAPAS:
    arquivo = os.path.join(DESTINO, slug + ".jpg")
    if os.path.exists(arquivo) and os.path.getsize(arquivo) > 0:
        pulados += 1
        continue
    try:
        url = url_da_capa(titulos)
        if not url:
            raise ValueError("sem imagem no artigo")
        conteudo = pegar(url)
        with open(arquivo, "wb") as f:
            f.write(conteudo)
        os.chmod(arquivo, 0o644)
        ok += 1
        print(f"OK      {slug}.jpg  ({len(conteudo)//1024} KB)")
    except Exception as erro:
        falhas.append(slug)
        print(f"FALHOU  {slug}  -> {erro}")
    time.sleep(0.5)

print(f"\nBaixadas: {ok} | Ja existiam: {pulados} | Falharam: {len(falhas)}")
if falhas:
    print("Falharam:", " ".join(falhas))
