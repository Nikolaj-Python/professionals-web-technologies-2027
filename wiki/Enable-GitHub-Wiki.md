# Как включить настоящую GitHub Wiki

API не позволяет создать Wiki автоматически. Сделайте вручную (1–2 минуты):

1. Откройте репозиторий → **Settings** → **General** → раздел **Features**
2. Включите **Wikis**
3. Перейдите на вкладку **Wiki**
4. Создайте страницы и скопируйте содержимое из папки `wiki/`:
   - `Home.md` → Home
   - `Getting-Started.md` → Getting Started
   - `Modules.md` → Modules
   - `FAQ.md` → FAQ

Либо клонируйте wiki-репозиторий:

```bash
git clone https://github.com/Nikolaj-Python/professionals-web-technologies-2027.wiki.git
cd professionals-web-technologies-2027.wiki
# скопируйте файлы из ../professionals-web-technologies-2027/wiki/
git add .
git commit -m "Initial wiki"
git push
```
