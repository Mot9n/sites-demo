# Превращает вывод -l в проверку синтаксиса всех php
import subprocess, glob, os
php = os.path.expandvars(r"%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.8.4_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe")
bad = []
for f in glob.glob("**/*.php", recursive=True):
    r = subprocess.run([php, "-l", f], capture_output=True, text=True)
    if r.returncode: bad.append((f, r.stdout.strip()))
print("файлов:", len(glob.glob('**/*.php', recursive=True)), "ошибок:", len(bad))
for f, e in bad: print(f, e)
