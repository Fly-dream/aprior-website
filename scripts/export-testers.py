"""Collect pending signups locally for review. No invitation is sent."""
import json
import os
from pathlib import Path
import re
import subprocess
import tempfile

import requests

ROOT = Path(__file__).resolve().parents[1]
HOME = Path.home() / '.aprior'
URL = 'https://server704.shared.spaceship.host/mcp'
session = requests.Session()
header = subprocess.check_output([ROOT / 'scripts/spaceship-hosting-headers.sh'], text=True)
session.headers.update({'Authorization': header.split(': ', 1)[1].strip(),
                        'Accept': 'application/json, text/event-stream'})


def rpc(method, **params):
    response = session.post(URL, json={'jsonrpc': '2.0', 'id': 1,
                            'method': method, 'params': params}, timeout=30)
    response.raise_for_status()
    if 'Mcp-Session-Id' in response.headers:
        session.headers['Mcp-Session-Id'] = response.headers['Mcp-Session-Id']
    text = response.content.decode()
    data = next((line[6:] for line in text.splitlines() if line.startswith('data: ')), text)
    return json.loads(data)['result']


rpc('initialize', protocolVersion='2025-03-26', capabilities={},
    clientInfo={'name': 'Aprior', 'version': '1'})
result = rpc('tools/call', name='fs_read', arguments={
    'root': 'home', 'path': 'aprior-test-requests/android.tsv'})
if result.get('isError'):
    raise SystemExit('Could not read signup file')
rows = json.loads(result['content'][0]['text'])['content'].splitlines()
emails = set()
for row in rows:
    email, timestamp, consent = row.split('\t')
    if consent != 'consent-v1' or not re.fullmatch(r'[a-z0-9][a-z0-9._+%\-]*@[a-z0-9.\-]+', email):
        raise SystemExit('Inspect unexpected signup record before exporting')
    emails.add(email)
with tempfile.NamedTemporaryFile(mode='w', dir=HOME, delete=False) as output:
    for email in sorted(emails):
        print(email, file=output)
dest = HOME / 'aprior-testers.csv'
os.replace(output.name, dest)
print(f'{len(emails)} requests in {dest}. Review before use. Google Play tracks actual opt-ins.')
