import re,json,sys
L=open(sys.argv[1]).read().splitlines()
out=[]
for l in L:
    if not l.startswith('- ') or l.startswith('- Reserva'): continue
    parts=[p.strip() for p in l[2:].split(' · ')]
    if len(parts)<3: continue
    name=parts[0]; tipo=parts[1]
    fecha=parts[-1] if re.match(r'\d{4}-\d{2}-\d{2}',parts[-1]) else ''
    txt=' · '.join(parts[2:])
    urls=re.findall(r'https?://[^\s,)]+',txt)
    emails=re.findall(r'[\w.+-]+@[\w-]+\.[\w.]+',txt)
    phones=[re.sub(r'\D','',p) for p in re.findall(r'(?<!\d)(?:\+34\s?)?[6789]\d(?:[\s.]?\d){7}(?!\d)',txt)]
    phones=[p[-9:] for p in phones]
    seen=[];[seen.append(p) for p in phones if p not in seen]
    zona=[p for p in parts[2:-1] if not re.search(r'https?://|\d{3}\s?\d{2,3}\s?\d{2,3}',p) and 'ver tarjeta' not in p and p!='panel']
    web=[p for p in parts if p.startswith('web ')]
    out.append(dict(nombre=name,tipo=tipo,zona=', '.join(zona)[:140],telefonos=seen,emails=emails,urls=urls,fecha=fecha,web=[w[4:] for w in web]))
json.dump(out,open('contactos.json','w'),ensure_ascii=False,indent=1)
print(len(out), sum(1 for o in out if not o['telefonos']), sum(1 for o in out if o['emails']), sum(1 for o in out if any(p[0] in '67' for p in o['telefonos'])))
for o in out[:3]+out[-3:]: print(o)
