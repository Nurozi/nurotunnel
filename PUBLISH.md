# انتشار در GitHub

این فایل برای نگهدارندهٔ پروژه است. Git و GitHub CLI را نصب کنید و در پوشهٔ استخراج‌شده اجرا کنید.

```bash
gh auth login --web
git init -b main
git add .
git commit -m "Prepare NuroTunnel public beta"
gh repo create nurotunnel --public --source=. --remote=origin --push
gh release create v1.0.0-beta.1 --target main --prerelease --title "NuroTunnel v1.0.0-beta.1" --notes-file CHANGELOG.md
```

GitHub برای هر Release یک ZIP و tar.gz از سورس همان نسخه می‌سازد. نشانی مخزن را در README جایگزین کنید تا کاربران دستور نصب آمادهٔ کپی داشته باشند. فایل‌های تنظیمات زنده، توکن‌ها، رسیدها، بکاپ پایگاه داده و اطلاعات پنل سرویس را در ریپو یا فایل‌های Release قرار ندهید.
