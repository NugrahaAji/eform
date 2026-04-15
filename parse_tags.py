import re

with open('resources/views/officer/fundingOfficer/applicationDetail.blade.php', 'r', encoding='utf-8') as f:
    text = f.read()

# Find all blade tags
tags = re.findall(r'@([a-zA-Z]+)\b', text)
counts = {}
for t in tags:
    counts[t] = counts.get(t, 0) + 1

print("Blade Tags Found:")
for k, v in counts.items():
    print(f"@{k}: {v}")

print("\nAll Opening/Closing tags in order:")
for m in re.finditer(r'@(if|elseif|else|endif|foreach|endforeach|isset|empty|auth|guest)\b', text):
    print(f"Line {text.count(chr(10), 0, m.start()) + 1}: {m.group(0)}")
