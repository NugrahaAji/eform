import re

with open('resources/views/officer/fundingOfficer/applicationDetail.blade.php', 'r', encoding='utf-8') as f:
    text = f.read()

out = []
# Find all matches of $variable[...] where the content of [...] is not a quoted string
matches = re.finditer(r'\$[\w_]+\[([^\]]+)\]', text)
out.append("Array accesses without plain string keys:")
for m in matches:
    key = m.group(1).strip()
    if not (key.startswith("'") and key.endswith("'")) and not (key.startswith('"') and key.endswith('"')):
        out.append(f"Line {text.count(chr(10), 0, m.start()) + 1}: {m.group(0)}")

# ALSO check CreditApplicationService.php!
with open('app/Services/CreditApplicationService.php', 'r', encoding='utf-8') as f:
    text2 = f.read()

matches = re.finditer(r'\$[\w_]+\[([^\]]+)\]', text2)
out.append("\nService accesses:")
for m in matches:
    key = m.group(1).strip()
    if not (key.startswith("'") and key.endswith("'")) and not (key.startswith('"') and key.endswith('"')):
        out.append(f"Line {text2.count(chr(10), 0, m.start()) + 1}: {m.group(0)}")

with open('public/test_array_out.txt', 'w') as f:
    f.write('\n'.join(out))
