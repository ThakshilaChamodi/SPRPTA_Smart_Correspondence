SPRPTA SMART CORRESPONDENCE MANAGEMENT SYSTEM
================================================

මෙය Southern Provincial Road Passenger Transport Authority සඳහා සකස් කළ PHP + MySQL web application prototype එකකි.

අඩංගු ප්‍රධාන පහසුකම්
----------------------
1. Incoming letters ලියාපදිංචි කිරීම.
2. Reference number ස්වයංක්‍රීයව නිර්මාණය කිරීම.
3. ලිපි PDF/JPG/PNG ලෙස upload කිරීම.
4. Administration / Operations / Accounts divisions වෙත යොමු කිරීම.
5. අංශය, නිලධාරියා සහ status වෙනස් කිරීම.
6. Letter timeline / handover history.
7. Reply details සහ reply document එක සුරැකීම.
8. QR tracking identifier.
9. Dashboard, workload, overdue count, charts.
10. Search, filters, print view, reports.
11. Admin විසින් divisions සහ staff accounts කළමනාකරණය.
12. Audit trail.

XAMPP හරහා ස්ථාපනය
--------------------
1. XAMPP Control Panel විවෘත කර Apache සහ MySQL Start කරන්න.
2. ZIP එක extract කරන්න.
3. SPRPTA_Smart_Correspondence folder එක C:\xampp\htdocs\ වෙත copy කරන්න.
4. Browser එකෙන් http://localhost/phpmyadmin වෙත යන්න.
5. Import tab එක තෝරා database.sql file එක import කරන්න.
   (එය sprpta_correspondence database එක නිර්මාණය කරයි.)
6. config.php file එක විවෘත කර MySQL username/password අවශ්‍ය නම් වෙනස් කරන්න.
7. Browser එකෙන් http://localhost/SPRPTA_Smart_Correspondence/ වෙත යන්න.
   Folder name එක වෙනස් කළහොත් config.php හි BASE_URL අගයත් update කරන්න.
8. uploads/letters folder එකට PHP හට write permission තිබිය යුතුය.

Demo login
----------
Email: admin@sprpta.lk
Password: password

ආරක්ෂාව සඳහා පළමු login එකෙන් පසු demo password එක වෙනස් කරන්න.
Demo admin account එකේ database.sql password hash එක password සඳහා සකසා ඇත.

පාරිභෝගික ගිණුම්
----------------
- පවතින database එකකට upgrade කරන විට phpMyAdmin හරහා database_customer_portal_migration.sql එක එක් වරක් import කරන්න. අලුත් install එකකට database.sql පමණක් import කිරීම ප්‍රමාණවත්ය.
- ලිපි ලියාපදිංචි කිරීමේ ස්වයංක්‍රීය reference number සහ recipient name සඳහා database_letter_registration_migration.sql එකද import කරන්න.
- Sender Position dropdown එක සඳහා පවතින database එකකට database_sender_position_migration.sql එක import කරන්න.
- Sender dashboard accounts සහ role-restricted dashboards සඳහා database_sender_accounts_migration.sql එක import කරන්න. ඉන්පසු Admin පිටුවේ Sender dashboard account වර්ගය තෝරා අදාළ තනතුර සමඟ ගිණුම සාදන්න.
- Admin ලෙස පිවිස Staff & customer accounts පිටුවෙන් customer ගිණුමක් සාදන්න. Customer එකට සකස් කළ email සහ password එක ලබා දෙන්න.
- ලිපියක් ලියාපදිංචි කරන විට එය අදාළ customer ගිණුමට සම්බන්ධ කරන්න. Customer login වූ පසු පෙන්වන්නේ එම ගිණුමට සම්බන්ධ ලිපිවල යොමු අංකය, මාතෘකාව සහ තත්ත්වය පමණි.

වැදගත්
-------
- මෙය ක්‍රියාත්මක කළ හැකි prototype / pilot version එකකි. ආයතනයේ production server එකට deploy කිරීමට පෙර ICT/IT නිලධාරියෙකු විසින් security review, HTTPS, backup, access policy, file upload restrictions සහ password reset process සකස් කළ යුතුය.
- QR code එකේ අන්තර්ගත වන්නේ reference/subject හඳුනාගැනීමේ තොරතුරු පමණි; එය public tracking URL එකක් නොවේ.
- Email/SMS notifications, Sinhala/Tamil interface, LDAP/AD login, official e-signature සහ automated SLA escalation production phase එකේ සම්බන්ධ කළ හැක.
- Default divisions තුන Admin විසින් වෙනස් කළ හැක.
