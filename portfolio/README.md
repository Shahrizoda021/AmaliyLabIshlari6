Qisqacha foydalanish:

1) `add_portfolio_host.ps1` (Administrator PowerShell sifatida ishga tushiring)
   - Bu hosts fayliga `127.0.0.1 portfolio` satrini qo'shadi (agar mavjud bo'lmasa) va hosts faylini backup qiladi.

2) `generate_files_json.ps1` (oddiy PowerShell, Admin shart emas)
   - Bu `D:\OSPanel\domains\lab1topshiriq` ... `lab15topshiriq` papkalarini tekshiradi va har birida `files.json` yaratadi, unda papkadagi `.pdf`, `.html`, `.htm` fayllarining ro'yxati bor.

3) Sinash:
   - Open Server-ni ishga tushiring.
   - Agar hosts qo'shilgan bo'lsa, brauzerda `http://portfolio/` oching va `Amaliy mashg'ulotlar` bo'limini tekshiring.
   - Agar `Hujjatlar` tugmasi ishlamasa, `generate_files_json.ps1`ni ishga tushiring va sahifani yangilang.

Agar xato yuzaga kelsa: curl natijalarini yoki Apache error log-dan oxirgi satrlarni yuboring, men yordam beraman.